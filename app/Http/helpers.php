<?php

use Illuminate\Http\JsonResponse;


function invalidApiEndpoint(): JsonResponse
{
    return errorResponse(trans('lang.invalid_endpoint'), 404);
}


function jsonResponse($data, $code = 200): JsonResponse
{
    return response()->json($data, $code);
}


function successResponse($message = '', $data = [], $code = 200) : JsonResponse
{
    return jsonResponse(['success' => true, 'message' => $message, 'data' => $data], $code);
}

function errorResponse($message, $code = 500) : JsonResponse
{
    return jsonResponse(['success' => false, 'message' => $message], $code);
}
