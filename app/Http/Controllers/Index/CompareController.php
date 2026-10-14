<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $token = session()->getId();

        if($request->token){
            $compareIds = $this->getCompareBySessionId($request->token);

            if(empty($compareIds)){
                return abort(404);
            }
        }

        else{
            $compareIds = session()->get('compare', []);
        }

        $apartments = Apartment::with([
            'floor',
            'houseType.images',
            'houseType.customAttributeRelation',
            'apartmentTypes',
            'images',
            'customAttributeRelation',
        ])->whereIn('id', $compareIds)->get();

        return view('index2024.compare.index', compact('apartments', 'token'));
    }

    public function getCompareBySessionId($token)
    {
        $session = DB::table('sessions')->where('id', $token)->first();

        if (!$session) {
            return [];
        }

        $payload = base64_decode($session->payload);
        $data = unserialize($payload);

        return $data['compare'] ?? [];
    }

    public function toggle(Apartment $apartment)
    {
        if (!request()->ajax()) {
            abort(404);
        }

        $compare = session()->get('compare', []);

        $index = array_search($apartment->id, $compare);

        if ($index !== false) {
            unset($compare[$index]);
        } else {
            $compare[] = $apartment->id;
        }

        session()->put('compare', array_values($compare));
        session()->save();

        return response()->json([
            'count' => count($compare),
        ]);
    }
}
