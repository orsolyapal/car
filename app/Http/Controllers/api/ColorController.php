<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Color;

class ColorController extends Controller
{
    public function index(){
        $colors=DB::table('colors')->get();
        return response()->json($colors, 200);
    }

    public function show(Color $color){
        return response()->json($color, 200);
    }

    public function create(Request $request){
        $color=DB::table('colors')->insert([
            "name" => $request->name,
            "created_at" => now()
        ]);
        return response()->json($color, 200);
    }

    public function update(Request $request, $id){
        $color = DB::table('colors')->where('id', $id)->first();
        if (!$color) {
            return response()->json(['message' => 'Color not found'], 404);
        }

        DB::table('colors')->where('id', $id)->update([
            "name" => $request->name,
            "updated_at" => now()
        ]);

        return response()->json([
            "message" => "Color updated successfully.", 200]);
    }

    public function destroy($color){
        DB::table('colors')->delete($color);
        return response()->json("Sikeres törlés.", 200);
    }
}
