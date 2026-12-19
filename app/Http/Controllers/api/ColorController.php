<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;
use App\Services\ColorService;

class ColorController extends Controller
{
    public function __construct(protected ColorService $colorService){}

    public function index(){
        $colors=this.colorService.getColors();
        return response()->json(["message" => "success", "data" => $colors], 200);
    }

    public function show(Color $color){
        if(!$color){
            return response()->json(["message" => "Color not found."], 404);
        }
        return response()->json(["message" => "success", "data" => $color], 200);
    }

    public function create(Request $request){
        $last_id=this.colorService.createColor($request);
        if(!$last_id){
            return response()->json(["message" => "Failed to create color."],500);
        }
        return response()->json(["message" => "Color saved successfully."], 201);
    }

    public function update(Request $request, $id){
        $color = this.colorService.getColor($id);
        if (!$color) {
            return response()->json(['message' => 'Color not found'], 404);
        }
        this.colorService.updateColor($request,$id);
        return response()->json(["message" => "Color updated successfully.", 200]);
    }

    public function destroy($color){
        this.colorService.destroyColor($color);
        return response()->json(["message" => "Color deleted successfully."], 200);
    }
}
