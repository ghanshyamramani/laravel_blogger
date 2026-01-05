<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Exception;
class BaseController extends Controller
{
    public function sendResponse($result, $message = '')
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }
    public function handleException(Exception $e): JsonResponse
    {
        \Log::error($e);

        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error',
            'error'   => $e->getMessage(), 
        ], 500);
    }
}
