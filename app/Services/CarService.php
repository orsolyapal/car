<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Support\Facades\DB;

class CarService
{
    public function __construct() {}

    public function getCars(){
        return DB::table('cars')->join('types', 'cars.type_id', '=', 'types.id' )
        ->join('colors', 'cars.color_id', '=', 'colors.id')
        ->select('cars.id', 'cars.name', 'cars.amount', 'types.name as type', 'colors.name as color')
        ->get();
    }

    public function getCarById($id){
        return DB::table('cars')->where('id', $id)->get();
    }

    public function getCarByName($name){
        return DB::table('cars')->join('types', 'cars.type_id', '=', 'types.id')
            ->join('colors', 'cars.color_id', '=', 'colors.id')
            ->select('cars.id', 'cars.name', 'cars.amount', 'types.name as type', 'colors.name as color')
            ->where('cars.name', $name)
            ->first();
    }

    public function createCar(Request $request){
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
        
        return DB::table('cars')->insertGetId($validatedData);
    }

    public function updateCar(Request $request, $id) {
        return $validatedData = $request->validate([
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

        return DB::table('cars')->where('id', $id)->update($validatedData);
    }

    public function destroyCar(Car $car) {
        DB::table('cars')->delete($car);
    }
}