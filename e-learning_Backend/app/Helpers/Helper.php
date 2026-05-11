<?php

/**
 * Return a JSON response with status code and message.
 *
 * @param int $statusCode HTTP status code
 * @param string $message Response message
 */
function statusResponse($statusCode, $message) {
    return response()->json([
        'statusCode' => $statusCode,
        'message' => $message
    ], $statusCode);
}

/**
 * Return a JSON response with custom status code, HTTP status, message, and data.
 *
 * @param mixed $statusCode Custom status code (can be string like 'ACC013' or int like 200)
 * @param int $httpStatus HTTP status code for the response
 * @param string $message Response message
 * @param mixed $data Response data payload
 */
function statusResponse2($statusCode, $httpStatus, $message, $data) {
    return response()->json([
        'statusCode' => $statusCode,
        'message' => $message,
        'data' => $data
    ], $httpStatus);
}