<?php

namespace App\Exceptions;

use Throwable;
use App\Traits\HasErrorNotification;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\GoneHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotAcceptableHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\HttpKernel\Exception\UnsupportedMediaTypeHttpException;

class RenderException
{
    use HasErrorNotification;

    public function __invoke(Throwable $e, $request)
    {
        // 400 - Bad Request
        if ($e instanceof BadRequestHttpException) {
            return response()->json([
                'status' => 400,
                'success' => false,
                'message' =>  __('messages.bad_request'),
            ], 400);
        }

        // 401 - Unauthorized
        if ($e instanceof AuthenticationException) {
            return response()->json([
                'status' => 401,
                'success' => false,
                'message' => __('messages.unauthorized'),
            ], 401);
        }

        // 403 - Forbidden
        if ($e instanceof AccessDeniedHttpException || $e instanceof UnauthorizedException) {
            return response()->json([
                'status' => 403,
                'success' => false,
                'message' =>  __('messages.forbidden'),
            ], 403);
        }

        // 404 - Not Found
        if ($e instanceof NotFoundHttpException) {
            $message = $e->getMessage();

            if (empty($message) || $message === 'route not found') {
                $message = __('messages.not_found');
            }

            return response()->json([
                'status' => 404,
                'success' => false,
                'message' => $message,
            ], 404);
        }

        // 405 - Method Not Allowed
        if ($e instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'status' => 405,
                'success' => false,
                'message' =>  __('messages.method_not_allowed'),
            ], 405);
        }

        // 406 - Not Acceptable
        if ($e instanceof NotAcceptableHttpException) {
            return response()->json([
                'status' => 406,
                'success' => false,
                'message' =>  __('messages.not_acceptable'),
            ], 406);
        }

        // 408 - Request Timeout
        if ($e instanceof HttpException && $e->getStatusCode() === 408) {
            return response()->json([
                'status' => 408,
                'success' => false,
                'message' =>  __('messages.request_timeout'),
            ], 408);
        }

        // 409 - Conflict
        if ($e instanceof ConflictHttpException) {
            return response()->json([
                'status' => 409,
                'success' => false,
                'message' =>  __('messages.conflict'),
            ], 409);
        }

        // 410 - Gone
        if ($e instanceof GoneHttpException) {
            return response()->json([
                'status' => 410,
                'success' => false,
                'message' =>  __('messages.gone'),
            ], 410);
        }

        // 413 - Payload Too Large
        if ($e instanceof HttpException && $e->getStatusCode() === 413) {
            return response()->json([
                'status' => 413,
                'success' => false,
                'message' =>  __('messages.payload_too_large'),
            ], 413);
        }

        // 415 - Unsupported Media Type
        if ($e instanceof UnsupportedMediaTypeHttpException) {
            return response()->json([
                'status' => 415,
                'success' => false,
                'message' =>  __('messages.unsupported_media_type'),
            ], 415);
        }

        // 422 - Validation Exception
        if ($e instanceof ValidationException) {
            return response()->json([
                'status' => 422,
                'success' => false,
                'message' => __('messages.validation'),
                'errors' => $e->errors(),
            ], 422);
        }

        // 429 - Too Many Requests
        if ($e instanceof TooManyRequestsHttpException) {
            return response()->json([
                'status' => 429,
                'success' => false,
                'message' =>  __('messages.too_many_requests'),
            ], 429);
        }

        // HttpResponseException - handle custom HTTP responses
        if ($e instanceof HttpResponseException) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();

            $content = json_decode($response->getContent(), true);

            return response()->json([
                'status' => $content['status'] ?? $statusCode,
                'success' => false,
                'message' => $content['message'] ?? __('messages.error'),
            ], $statusCode);
        }

        // 501 - Not Implemented
        if ($e instanceof HttpException && $e->getStatusCode() === 501) {
            $this->notifyITTeam($e, $request, 501);

            return response()->json([
                'status' => 501,
                'success' => false,
                'message' =>  __('messages.not_implemented'),
            ], 501);
        }

        // 502 - Bad Gateway
        if ($e instanceof HttpException && $e->getStatusCode() === 502) {
            $this->notifyITTeam($e, $request, 502);

            return response()->json([
                'status' => 502,
                'success' => false,
                'message' =>  __('messages.bad_gateway'),
            ], 502);
        }

        // 503 - Service Unavailable
        if ($e instanceof ServiceUnavailableHttpException) {
            $this->notifyITTeam($e, $request, 503);

            return response()->json([
                'status' => 503,
                'success' => false,
                'message' =>  __('messages.service_unavailable'),
            ], 503);
        }

        // 504 - Gateway Timeout
        if ($e instanceof HttpException && $e->getStatusCode() === 504) {
            $this->notifyITTeam($e, $request, 504);

            return response()->json([
                'status' => 504,
                'success' => false,
                'message' =>  __('messages.gateway_timeout'),
            ], 504);
        }

        // 500 - Internal Server Error (default)
        $this->notifyITTeam($e, $request, 500);

        return response()->json([
            'status' => 500,
            'success' => false,
            'message' =>  __('messages.server_error'),
        ], 500);
    }
}
