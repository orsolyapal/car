<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;
use App\Services\ColorService;
use App\traits\ResponseHandler;
use Closure;
use Illuminate\Database\QueryException;

class ColorController extends Controller
{

    use ResponseHandler;
    public function __construct(protected ColorService $colorService){}

    public function tryToExecute(Closure $callback, string $databaseError, string $otherError):mixed
    {
        try {
            $result = $callback();
            return ["error" => false, "data" => $result];
        } catch (QueryException $e) {
            report($e);
            return ["error" => true, "message" => 'Database error while ' . $databaseError, "code" => 409];
        } catch (Throwable $e) {
            report($e);
            return ["error" => true, "message" => 'Failed to ' . $otherError, "code" => 500];
        }
    }

    public function index(){
        $colors = $this->tryToExecute(
            callback: fn () => $this->colorService->getColors(),
            databaseError: 'searching colors',
            otherError: 'search colors'
        );
        if ($colors["error"]){
            return $this->sendError($colors["message"], $colors["code"]);
        }
        return $this->sendResponse($colors["data"]);
    }

    public function show($id){
        $color = $this->tryToExecute(
            callback: fn () => $this->colorService->getColor($id),
            databaseError: 'searching color',
            otherError: 'search color'
        );
        if($color["error"]){
            return $this->sendError($color["message"], $color["code"]);
        } 
        if(!$color["data"]){
            return $this->sendError("Color not found.", 404);
        }
        return $this->sendResponse($color["data"]);
    }

    public function create(Request $request){
        $last_id=$this->tryToExecute(
            callback: fn () => $this->colorService->createColor($request),
            databaseError: 'creating color',
            otherError: 'create color'
        );
        if($last_id["error"]){
            return $this->sendError($last_id["message"], $last_id["code"]);
        }
        $color=$this->colorService->getColor($last_id["data"]);
        return $this->sendResponse($color, "Color saved successfully.", 201);
    }

    public function update(Request $request, $id)
    {
        $color = $this->tryToExecute(
            callback: fn () => $this->colorService->getColor($id),
            databaseError: 'searching color',
            otherError: 'search color'
        );
        if ($color["error"]) {
           return $this->sendError($color["message"], $color["code"]);
        }
        if (!$color["data"]){
            return $this->sendError('Color not found', 404);
        }

        $updated = $this->tryToExecute(
            callback: fn () => $this->colorService->updateColor($request, $id),
            databaseError: 'updating color',
            otherError: 'update color',
        );

        if($updated["error"]){
           return $this->sendError($updated["message"], $updated["code"]);
        }

        $color=$this->colorService->getColor($id);
        return $this->sendResponse($color, "Color updated successfully.");
    }

    public function destroy($id){
        $color = $this->tryToExecute(
            callback: fn () => $this->colorService->getColor($id),
            databaseError: 'searching color',
            otherError: 'search color'
        );
        if ($color["error"]) {
           return $this->sendError($color["message"], $color["code"]);
        }
        if (!$color["data"]){
            return $this->sendError('Color not found', 404);
        }

        
        $deleted = $this->tryToExecute(
            callback: fn () => $this->colorService->destroyColor($id),
            databaseError: 'deleting color',
            otherError: 'delete color'
        );

        if ($deleted["error"]){
           return $this->sendError($deleted["message"], $deleted["code"]);
        }

        return $this->sendResponse($color["data"], "Color deleted successfully.");
    }
}