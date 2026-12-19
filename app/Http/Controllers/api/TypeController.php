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
        return response()->json($type, 200);
    }

    public function create(Request $request){
        DB::table('types')->insert([
            "name" => $request->name,
            "created_at" => now()
        ]);
        return response()->json($request, 200);
    }

    public function update(Request $request, $id){
        DB::table('types')->where('id', $id)->update([
            "name" => $request->name,
            "updated_at" => now()
        ]);
        return response()->json(["message"=>"Type updated successfully.", 200]);
    }

    public function destroy($id){
        DB::table('types')->where('id', $id)->delete();
        return response()->json(["message"=>"Type deleted successfully.", 200]);
    }
}
