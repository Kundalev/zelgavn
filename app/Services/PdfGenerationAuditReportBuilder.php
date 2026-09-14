<?php

namespace App\Services;

class PdfGenerationAuditReportBuilder
{
    public function build(
        array $apartments,
        string $commandOutput,
        int $exitCode,
        string $startedAt,
        string $finishedAt
    ): array {
        $processed = $this->parseProcessedApartments($commandOutput);
        $items = [];

        foreach ($apartments as $apartment) {
            $id = (int) $apartment['id'];

            if (isset($processed[$id])) {
                $result = $processed[$id];
            } else {
                $reason = $this->exclusionReason($apartment);
                $result = [
                    'result' => 'not_generated',
                    'reason' => $reason ?? $this->unprocessedReason($exitCode),
                    'category' => $reason === null ? 'not_processed' : 'excluded',
                ];
            }

            $items[] = array_merge($apartment, $result);
        }

        return [
            'started_at' => $startedAt,
            'finished_at' => $finishedAt,
            'exit_code' => $exitCode,
            'summary' => [
                'total' => count($items),
                'generated' => count(array_filter($items, fn (array $item) => $item['result'] === 'generated')),
                'not_generated' => count(array_filter($items, fn (array $item) => $item['result'] === 'not_generated')),
                'failed' => count(array_filter($items, fn (array $item) => $item['category'] === 'failed')),
                'already_existed' => count(array_filter($items, fn (array $item) => $item['category'] === 'already_existed')),
                'excluded' => count(array_filter($items, fn (array $item) => $item['category'] === 'excluded')),
            ],
            'items' => $items,
            'command_output' => $commandOutput,
        ];
    }

    private function parseProcessedApartments(string $output): array
    {
        $output = preg_replace('/\e\[[0-9;]*m/', '', $output) ?? $output;
        $processed = [];
        $currentId = null;

        foreach (preg_split('/\R/', $output) as $line) {
            if (preg_match('/Processing:\s*\(ID:\s*(\d+)\)/', $line, $matches)) {
                $currentId = (int) $matches[1];
                continue;
            }

            if ($currentId === null) {
                continue;
            }

            if (str_contains($line, 'Generated')) {
                $processed[$currentId] = [
                    'result' => 'generated',
                    'reason' => null,
                    'category' => 'generated',
                ];
                $currentId = null;
                continue;
            }

            if (str_contains($line, 'Already exists')) {
                $processed[$currentId] = [
                    'result' => 'not_generated',
                    'reason' => 'Файл на текущую дату уже существовал',
                    'category' => 'already_existed',
                ];
                $currentId = null;
                continue;
            }

            if (preg_match('/Error:\s*(.+)$/u', $line, $matches)) {
                $processed[$currentId] = [
                    'result' => 'not_generated',
                    'reason' => trim($matches[1]),
                    'category' => 'failed',
                ];
                $currentId = null;
            }
        }

        return $processed;
    }

    private function exclusionReason(array $apartment): ?string
    {
        if (!empty($apartment['is_disabled'])) {
            return 'Квартира отключена';
        }

        if (empty($apartment['has_house'])) {
            return 'Дом не найден';
        }

        if (!empty($apartment['house_is_disabled'])) {
            return 'Дом отключён';
        }

        if ($apartment['status'] === null) {
            return 'Статус не задан';
        }

        $status = (int) $apartment['status'];
        if (in_array($status, [0, 3, 4], true)) {
            return "Статус {$status} исключён из ночной генерации";
        }

        return null;
    }

    private function unprocessedReason(int $exitCode): string
    {
        return $exitCode === 0
            ? 'Команда не обработала квартиру'
            : "Команда завершилась с кодом {$exitCode} и не обработала квартиру";
    }
}
