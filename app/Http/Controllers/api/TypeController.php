<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Type;

class TypeController extends Controller
{
    public function index(){
        $types=DB::table('types')->get();
        return response()->json($types, 200);
    }

    public function show(Type $type){
        if (!$type) {
            return response()->json(['message' => 'Type not found'], 404);
        }
        return response()->json($type, 200);
    }

    public function create(Request $request){         
        $last_id=DB::table('types')->insertGetId([
            "name" => $request->name,
            "created_at" => now()
        ]);

        if (!$last_id){
            return response()->json(["message" => "Failed to create type."], 500);
        }
        return response()->json(["message" => "Type saved successfully. (ID: $last_id)"], 201);
    }

    public function update(Request $request, $id){
        $type = DB::table('types')-where('id', $id)->first();
        if (!$type) {
            return response()->json(["message" => "Type not found."], 404);
        }
        DB::table('types')->where('id', $id)->update([
            "name" => $request->name,
            "updated_at" => now()
        ]);
        return response()->json(["message"=>"Type updated successfully."], 200);
    }

    public function destroy($id){
        DB::table('types')->where('id', $id)->delete();
        return response()->json(["message"=>"Type deleted successfully."], 200);
    }
}
