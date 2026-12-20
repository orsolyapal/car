<?php

namespace App\Services;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ColorService
{
    public function __construct() {}

    public function getColors() {
        return $colors=DB::table('colors')->get();
    }

    public function getColor($id) {
        return DB::table('colors')->where('id', $id)->first();
    }

    public function createColor(Request $request) {
        return DB::table('colors')->insertGetId([
            "name" => $request->name,
            "created_at" => now()
        ]);
    }

    public function updateColor(Request $request, $id) {
        return DB::table('colors')->where('id', $id)->update([
            "name" => $request->name,
            "updated_at" => now()
        ]);
    }

    public function destroyColor($id){
        return DB::table('colors')->delete($id);
    }
}