<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{

    public function index(Request $request)
    {
        $token = session()->getId();

        if($request->token){
            $favoriteIds = $this->getFavoritesBySessionId($request->token);

            if(empty($favoriteIds)){
                return abort(404);
            }
        }

        else{
            $favoriteIds = session()->get('favorites', []);
        }

        $apartments = Apartment::with([
            'floor',
            'houseType.images',
            'houseType.customAttributeRelation',
            'apartmentTypes',
            'images',
            'customAttributeRelation',
        ])->whereIn('id', $favoriteIds)->get();

        return view('index2024.favorites.index', compact('apartments', 'token'));
    }

    public function getFavoritesBySessionId($token)
    {
        $session = DB::table('sessions')->where('id', $token)->first();

        if (!$session) {
            return [];
        }

        $payload = base64_decode($session->payload);
        $data = unserialize($payload);

        return $data['favorites'] ?? [];
    }

    public function toggle(Apartment $apartment)
    {
        if (!request()->ajax()) {
            abort(404);
        }

        $favorites = session()->get('favorites', []);

        $index = array_search($apartment->id, $favorites);

        if ($index !== false) {
            unset($favorites[$index]);
        } else {
            $favorites[] = $apartment->id;
        }

        session()->put('favorites', array_values($favorites));
        session()->save();

        return response()->json([
            'count' => count($favorites),
        ]);
    }
}
