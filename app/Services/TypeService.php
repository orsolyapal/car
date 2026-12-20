<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Type;

class TypeService
{
    public function __construct() {}

    public function getTypes() {
        return DB::table('types')->get();
    }

    public function getType($id) {
        return DB::table('types')->where('id', $id)->first();
    }

    public function createType(Request $request) {
        return DB::table('types')->insertGetId([
            "name" => $request->name,
            "created_at" => now()
        ]);
    }

    public function updateType(Request $request, $id) {
        return DB::table('types')->where('id', $id)->update([
            "name" => $request->name,
            "updated_at" => now()
        ]);
    }

    public function destroyType(Type $type) {
        return DB::table('types')->delete($type->id);
    }
}