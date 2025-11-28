<?php

namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponseTrait
{
    public function responseError($message = '', $code = '', $httpStatusCode = 500): Response
    {
        return $this->apiResponse($message, $code, $httpStatusCode);
    }

    public function responseSuccess($message = '', $code = '', $httpStatusCode = 200): Response
    {
        return $this->apiResponse($message, $code, $httpStatusCode);
    }

    public function responseArray($data, $message = '', $code = '', $httpStatusCode = 200): Response
    {
        $message = $message ?: __('messages.20001');
        $code = $code ?: 20001;

        if (empty($message)) {
            $message = __('messages.20001');
        }
        if (empty($code)) {
            $code = 20001;
        }

        $response['message'] = $message;
        $response['code'] = $code;
        $response['status_code'] = $httpStatusCode;
        $response['data'] = $data;

        return new Response($response, $httpStatusCode);
    }

    public function responseArraySrc($src, $data, $message = '', $code = '', $httpStatusCode = 200): Response
    {
        if (empty($message)) {
            $message = __('messages.20001');
        }
        if (empty($code)) {
            $code = 20001;
        }

        $response['message'] = $message;
        $response['code'] = $code;
        $response['status_code'] = $httpStatusCode;
        $response['src'] = $src;
        $response['data'] = $data;

        return new Response($response, $httpStatusCode);
    }

    public function responseErrorInternal($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30001');

        return $this->responseError($message, $code, 500);
    }

    public function responseErrorForbidden($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30002');

        return $this->responseError($message, $code, 403);
    }

    public function responseErrorBadRequest($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30005');

        return $this->responseError($message, $code, 400);
    }

    public function responseErrorUnauthorized($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30006');

        return $this->responseError($message, $code, 401);
    }

    public function responseErrorNotFound($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30007');

        return $this->responseError($message, $code, 404);
    }

    public function responseErrorUnprocessableEntity($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30008');

        return $this->responseError($message, $code, 422);
    }

    public function responseErrorConflict($message = '', $code = ''): Response
    {
        $message = $message ?: __('messages.30010');

        return $this->responseError($message, $code, 409);
    }

    public function responseArrayUnescaped($data, $message = '', $code = '', $httpStatusCode = 200): Response
    {
        if (empty($message)) {
            $message = __('messages.20001');
        }
        if (empty($code)) {
            $code = 20001;
        }

        $response = [
            'message' => $message,
            'code' => $code,
            'status_code' => $httpStatusCode,
            'data' => $data,
        ];
        // Encode the response as JSON with unescaped slashes
        $jsonResponse = json_encode($response, JSON_UNESCAPED_SLASHES);

        // Return the response with the appropriate content type and status code
        return new Response($jsonResponse, 200, ['Content-Type' => 'application/json']);
    }

    protected function apiResponse($message, $code = '', $httpStatusCode = Response::HTTP_OK): Response
    {
        $response['message'] = $message;
        $response['code'] = $code;
        $response['status_code'] = $httpStatusCode;

        return new Response($response, $httpStatusCode);

    }
}
