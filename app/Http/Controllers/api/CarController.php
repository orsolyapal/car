<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Type;
use App\Models\Color;
use Illuminate\Support\Facades\DB;


class CarController extends Controller
{
    public function index()
    {
        $cars = DB::table('cars')->join('types', 'cars.type_id', '=', 'types.id')
            ->join('colors', 'cars.color_id', '=', 'colors.id')
            ->select('cars.id', 'cars.name', 'cars.amount', 'types.name as type', 'colors.name as color')
            ->get();
        return response()->json($cars, 200);
    }

    public function show($name)
    {
        $car = DB::table('cars')->join('types', 'cars.type_id', '=', 'types.id')
            ->join('colors', 'cars.color_id', '=', 'colors.id')
            ->select('cars.id', 'cars.name', 'cars.amount', 'types.name as type', 'colors.name as color')
            ->where('cars.name', $name)
            ->first();
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }
        return response()->json($car, 200);
    }

    public function create(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:20|unique:cars',
            'amount' => 'required|integer|min:0',
            'type' => 'required|string|max:20|exists:types,name',
            'color' => 'required|string|max:20|exists:colors,name',
        ]);

        $type = DB::table('types')->where('name', $validatedData['type'])->first();
        $color = DB::table('colors')->where('name', $validatedData['color'])->first();
        $validatedData['type_id'] = $type->id;
        $validatedData['color_id'] = $color->id;
        $validatedData['created_at'] = now();
        unset($validatedData['type'], $validatedData['color']);
        
        $last_id = DB::table('cars')->insertGetId($validatedData);

        if (!$last_id) {
            return response()->json(['message' => 'Failed to create car'], 500);
        }
        return response()->json([ "message" => "Car saved successfully. (ID: $last_id)"], 201);
    }
    
    public function update(Request $request, $id)
    {
        $car = DB::table('cars')->where('id', $id)->first();
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        $validatedData = $request->validate([
            'name' => 'string|max:255',
            'amount' => 'integer|min:0',
            'type' => 'required|string|max:20|exists:types,name',
            'color' => 'required|string|max:20|exists:colors,name',
        ]);

        $type = DB::table('types')->where('name', $validatedData['type'])->first();
        $color = DB::table('colors')->where('name', $validatedData['color'])->first();
        $validatedData['type_id'] = $type->id;
        $validatedData['color_id'] = $color->id;
        $validatedData['updated_at'] = now();
        unset($validatedData['type'], $validatedData['color']);

        DB::table('cars')->where('id', $id)->update($validatedData);
        
        return response()->json([ "message" => "Car updated successfully.", "data" => $validatedData ], 200);
    }

    public function destroy($id)
    {
        $car = DB::table('cars')->where('id', $id)->first();
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        DB::table('cars')->where('id', $id)->delete();
        return response()->json(['message' => 'Car deleted successfully'], 200);
    }
}
