<?php

namespace App\Traits;

use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Http\Resources\Json\JsonResource;

trait ResponseTrait
{

    public function authSuccessResponse($message, $token, $data = null, $code = 200)
    {
        // $data = array_merge($data->toArray(), ['token' => $token]);
        return response()->json([
            'status' => true,
            // 'res_code' => $res_code,
            'message' => $message,
            'data' => array_merge($data->resolve(), ['token' => $token])
        ], $code);
    }
    public function authSuccessResponseAdmin($message, $token, $data = null, $code = 200)
    {
        // $data = array_merge($data->toArray(), ['token' => $token]);
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => array_merge($data->toArray(), ['token' => $token])
        ], $code);
    }
    public function paginateSuccessResponse($message, $data, $code = 200)
    {
        return response()->json([
            'message' => $message,
            'status' => true,
            'data' =>  $data->items(),
            'meta' => [
                'total' => $data->total(),
                'count' => $data->count(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'total_pages' => $data->lastPage(),
            ],
        ]);
    }
    public function dataSuccessResponse($message, $data,  $res_code = null, $code = 200)
    {

        return response()->json([
            'status' => true,
            'res_code' => $res_code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function noDataResponse($code = 204)
    {
        return response()->json([
            'status' => true,
        ], $code);
    }
    public function notFoundResponse($error_number, $message = 'not found', $code = 404)
    {
        return response()->json([
            'message' => $message,
            'status' => false,
            'error_number' => $error_number
        ], $code);
    }
    public function successResponse($message, $res_code = '', $code = 200)
    {

        return response()->json([
            'status' => true,
            'message' => $message,
            'res_code' => $res_code,
        ], $code);
    }



    public function errorResponse($message, $error_number = '', $code = 500)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'err-number' => $error_number
        ], $code);
    }


    public function Response($status, $message, $token, $data, $code)
    {

        $response = [
            'status' => $status,
            'message' => $message,
            '$code' => $code
        ];
        if ($data != null) {
            $response['data'] = $data;
        }
        if ($token != null) {
            $response['token'] = $token;
        }

        return response()->json($response, $code);
    }
}
