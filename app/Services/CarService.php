<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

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
            'name' => 'required|string|max:10|min:3|unique:cars',
            'amount' => 'required|integer|min:0',
            'type' => 'required|string|max:20|min:3|exists:types,name',
            'color' => 'required|string|max:20|min:3|exists:colors,name',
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
        $validatedData = $request->validate([
            'name' => 'required|string|max:10|min:3',
            'amount' => 'required|integer|min:0',
            'type' => 'required|string|max:20|min:3|exists:types,name',
            'color' => 'required|string|max:20|min:3|exists:colors,name',
        ]);

        $type = DB::table('types')->where('name', $validatedData['type'])->first();
        $color = DB::table('colors')->where('name', $validatedData['color'])->first();
        $validatedData['type_id'] = $type->id;
        $validatedData['color_id'] = $color->id;
        $validatedData['updated_at'] = now();
        unset($validatedData['type'], $validatedData['color']);

        return DB::table('cars')->where('id', $id)->update([
                'name' => $validatedData['name'],
                'amount' => $validatedData['amount'],
                'type_id' => $validatedData['type_id'],
                'color_id' => $validatedData['color_id'],
                'updated_at' => now()
        ]);
    }

    public function destroyCar(Car $car) {
        DB::table('cars')->delete($car);
    }
}