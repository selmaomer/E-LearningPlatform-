<?php

namespace App\Traits;

trait ApiResponseTrait
{
     public  static function successResponse($message = 'success', $status_code = 200,$data = [] )
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data'    => $data,
        ]);
        return response()->json($response,$status_code);
    }
    public  static function errorResponse($message = 'error',$status_code = 500,$data=[])
    {
        return response()->json([
            'status' => false,
            'message' => $message,
           'data' => $data,
        ]);
         return response()->json($response,$status_code);
    }
}