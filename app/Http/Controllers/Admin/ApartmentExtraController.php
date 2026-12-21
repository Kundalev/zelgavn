<?php

namespace App\Http\Controllers\Admin;

use App\Models\ApartmentExtra;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApartmentExtraController extends Controller
{
    protected function getModel()
    {
        return ApartmentExtra::class;
    }

    protected function getStoreValidationRules(Request $request, $model)
    {
        return array_merge(parent::getStoreValidationRules($request, $model), [
            'title' => ['required', 'string', 'max:255'],
        ]);
    }



    protected function fastActions(Request $request, $model)
    {
        if ($request->input('name') === 'title') {
            $request->validate(['value' => ['required', 'string', 'max:255']]);
        }
        return parent::fastActions($request, $model);
    }

    protected function save(Request $request, $model)
    {
        $staged = [];
        $connection = $model->getConnection();
        if ($connection->transactionLevel() !== 0) { throw new \LogicException('Admin image save requires its own transaction.'); }
        try {
            return $connection->transaction(function () use ($request, $model, &$staged, $connection) {
                if ($model->exists) { $model = $model->newQuery()->whereKey($model->getKey())->lockForUpdate()->firstOrFail(); }
                $model = parent::save($request, $model);
                $model->syncImages($request->input('images', []), function ($source, $owner) use (&$staged) {
                    if (!is_string($source) || !preg_match('~\Aimages-temp/[A-Za-z0-9_-]+\.[A-Za-z0-9]+\z~D', $source)) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['images' => 'Недопустимый источник изображения.']);
                    }
                    return \App\Models\Image\Image::upload($source, $owner, function ($disk, $source, $target) use (&$staged) {
                        $staged[] = ['source' => $source, 'target' => $target];
                        if (!$disk->copy($source, $target)) {
                            throw new \RuntimeException('Unable to copy uploaded image.');
                        }
                        return $target;
                    });
                });
                $connection->afterCommit(function () use ($staged) {
                    foreach (array_unique(array_column($staged, 'source')) as $source) {
                        try {
                            if (!\Storage::drive('images')->delete($source)) {
                                throw new \RuntimeException('Temporary image cleanup failed.');
                            }
                        } catch (\Throwable $ignored) {
                            \Log::warning('Temporary image retained after successful admin save.', ['operation' => 'delete_temp_after_commit', 'source' => $source]);
                        }
                    }
                });
                return $model;
            });
        } catch (\Throwable $error) {
            foreach ($staged as $entry) {
                try {
                    if (!\App\Models\Image\Image::where('path', $entry['target'])->exists()) {
                        if (!\Storage::drive('images')->delete($entry['target'])) { throw new \RuntimeException('Staged image cleanup failed.'); }
                    }
                } catch (\Throwable $ignored) {
                    \Log::error('Unreferenced staged image requires cleanup after failed admin save.', ['operation' => 'delete_staged_after_rollback', 'target' => $entry['target']]);
                }
            }
            throw $error;
        }
    }
}
