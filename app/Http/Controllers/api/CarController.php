<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Type;
use App\Models\Color;
use Illuminate\Support\Facades\DB;
use App\Services\CarService;
use App\traits\ResponseHandler;

class CarController extends Controller
{
    use ResponseHandler;
    public function __construct(protected CarService $carService){}

    public function index()
    {
        $cars = $this->carService->getCars();
        return $this->sendResponse($cars);
    }

    public function show(string $name)
    {
        $car = $this->carService->getCarByName($name);
        if (!$car) {
            return $this->sendError('Car not found', 404);
        }
        return $this->sendResponse($car);
    }

    public function create(Request $request)
    {
        $last_id = $this->carService->createCar($request);
        if (!$last_id) {
            return $this->sendError('Failed to create car', 500);
        }
        $car=$this->carService->getCarById($last_id);
        return $this->sendResponse($car, "Car saved successfully.", 201);
    }
    
    public function update(Request $request, $id)
    {
        $car=$this->carService->getCarById($id);
        if (!$car) {
            return $this->sendError('Car not found', 404);
        }
        $updated = $this->carService->updateCar($request, $id);
        if ($updated === 0){
            $this->sendError("Car not found", 404);
        }
        $car = $this->carService->getCarById($id);
        return $this->sendResponse($car, "Car updated successfully.");
    }

    public function destroy(Car $id)
    {
        $car = $this->carService->getCarById($id);
        if (!$car) {
            return $this->sendError('Car not found', 404);
        }
        $deleted = $this->carService->destroyCar($id);
        if ($deleted === 0){
            return $this->sendError('Car not found', 404);
        }
        return $this->sendResponse($car, 'Car deleted successfully');
    }
}
