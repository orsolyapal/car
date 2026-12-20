<?php

namespace App\traits;

trait ResponseHandler
{
    public function sendResponse(mixed $data, string $message="", int $code=200){
        return response()->json([
            "success" => true,
            "data" => $data,
            "message" => $message
        ], $code);
    }

    public function sendError(string $message="", int $code=400){
        return response()->json([
            "success" => false,
            "message" => $message
        ], $code);
    }
}
