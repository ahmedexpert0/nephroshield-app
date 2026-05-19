<?php

namespace App\Traits;

trait ApiResponseTrait
{
    /**
     * Success response
     */
    protected function success($data = null, string $message = null, int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Error response
     */
    protected function error(string $message = null, int $code = 400, $errors = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }

    /**
     * Created resource response
     */
    protected function created($data = null, string $message = 'Resource created successfully')
    {
        return $this->success($data, $message, 201);
    }

    /**
     * Updated resource response
     */
    protected function updated($data = null, string $message = 'Resource updated successfully')
    {
        return $this->success($data, $message, 200);
    }

    /**
     * Deleted resource response
     */
    protected function deleted(string $message = 'Resource deleted successfully')
    {
        return $this->success(null, $message, 200);
    }

    /**
     * Not found response
     */
    protected function notFound(string $message = 'Resource not found')
    {
        return $this->error($message, 404);
    }

    /**
     * Unauthorized response
     */
    protected function unauthorized(string $message = 'Unauthorized')
    {
        return $this->error($message, 401);
    }

    /**
     * Forbidden response
     */
    protected function forbidden(string $message = 'Forbidden')
    {
        return $this->error($message, 403);
    }

    /**
     * Validation error response
     */
    protected function validationError($errors, string $message = 'Validation errors')
    {
        return $this->error($message, 422, $errors);
    }
}