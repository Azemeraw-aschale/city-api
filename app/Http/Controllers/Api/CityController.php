<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CityController extends Controller
{
    
    private static array $cities = [
        ['id' => 1, 'name' => 'Addis Ababa'],
        ['id' => 2, 'name' => 'Adama'],
        ['id' => 3, 'name' => 'Hawassa'],
        ['id' => 4, 'name' => 'Mekelle'],
        ['id' => 5, 'name' => 'Gondar'],
    ];

   
    public function index()
    {
        return response()->json(self::$cities);
    }

   
    public function show($id)
    {
        $city = collect(self::$cities)->firstWhere('id', (int)$id);

        if (!$city) {
            return response()->json(['message' => 'City not found'], 404);
        }

        return response()->json($city);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $id = collect(self::$cities)->max('id') + 1;

        $city = [
            'id' => $id,
            'name' => $request->name
        ];

        self::$cities[] = $city;

        return response()->json($city, 201);
    }

    
    public function update(Request $request, $id)
    {
        foreach (self::$cities as &$city) {
            if ($city['id'] == $id) {
                $city['name'] = $request->name ?? $city['name'];
                return response()->json($city);
            }
        }

        return response()->json(['message' => 'City not found'], 404);
    }


    public function destroy($id)
    {
        foreach (self::$cities as $key => $city) {
            if ($city['id'] == $id) {
                unset(self::$cities[$key]);
                return response()->json(['message' => 'City deleted']);
            }
        }

        return response()->json(['message' => 'City not found'], 404);
    }
}
