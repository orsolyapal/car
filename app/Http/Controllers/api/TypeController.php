<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Type;
use App\Services\TypeService;
use App\traits\ResponseHandler;

class TypeController extends Controller
{
    use ResponseHandler;
    public function __construct(protected TypeService $typeService){}

    public function index(){
        $types=$this->typeService->getTypes();
        return $this->sendResponse($types);
    }

    public function show($id){
        $type = $this->typeService->getType($id);
        if (!$type) {
            return $this->sendError('Type not found', 404);
        }
        return $this->sendResponse($type);
    }

    public function create(Request $request){         
        $last_id=$this->typeService->createType($request);
        if (!$last_id){
            return $this->sendError("Failed to create type.", 500);
        }
        $type=$this->typeService->getType($last_id);
        return $this->sendResponse($type, "Type saved successfully.", 201);
    }

    public function update(Request $request, $id){
        $type = $this->typeService->getType($id);
        if (!$type) {
            return $this->sendError("Type not found.", 404);
        }
        $updated = $this->typeService->updateType($request, $id);
        if ($updated === 0) {
            return $this->sendError("Can't update type: $type->name", 400);
        }
        $type=$this->typeService->getType($type->id);
        return $this->sendResponse($type, "Type updated successfully.");
    }

    public function destroy($id){
        $type = $this->typeService->getType($id);
        if(!$type){
            return $this->sendError('Type not found1', 404);
        }
        $deleted = $this->typeService->destroyType($type);
        if ($deleted === 0) {
            return $this->sendError("Can't delete type: $type->name", 400);
        }
        return $this->sendResponse($type, "Type deleted successfully.");
    }
}
