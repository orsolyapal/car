<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Type;
use App\Models\Color;
use Illuminate\Support\Facades\DB;
use App\Services\CarService;


class CarController extends Controller
{
    public function __construct(protected CarService $carService){}

    public function index()
    {
        $cars = this.carService.getCars();
        return response()->json($cars, 200);
    }

    public function show($name)
    {
        $car = this.carService.getCarByName($name);
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }
        return response()->json($car, 200);
    }

    public function create(Request $request)
    {
        $last_id = this.carService.createCar($request);

        if (!$last_id) {
            return response()->json(['message' => 'Failed to create car'], 500);
        }
        return response()->json([ "message" => "Car saved successfully. (ID: $last_id)"], 201);
    }
    
    public function update(Request $request, $id)
    {
        $car = this.carService.getCarById($id);
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        this.carService.updateCar($request, $id);
        
        return response()->json([ "message" => "Car updated successfully.", "data" => $validatedData ], 200);
    }

    public function destroy($id)
    {
        $car = this.carService.getCarById($id);
        if (!$car) {
            return response()->json(['message' => 'Car not found'], 404);
        }

        this.carService.destroyCar($id);
        return response()->json(['message' => 'Car deleted successfully'], 200);
    }
}
