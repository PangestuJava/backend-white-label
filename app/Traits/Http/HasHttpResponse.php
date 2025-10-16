<?php

namespace App\Traits\Http;

use Illuminate\Http\Resources\Json\JsonResource;

trait HasHttpResponse
{
    public function success($data = null, $statusCode = 200, $message = 'Successfully')
    {
        $response = [
            'status' => $statusCode,
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    public function successPaginate($data = null, $statusCode = 200, $message = 'Successfully', $custom = [])
    {
        $response = [
            'status' => $statusCode,
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            if ($data instanceof JsonResource) {
                $response['data'] = [];

                // Tambahkan custom resource jika ada
                if (!empty($custom)) {
                    foreach ($custom as $key => $value) {
                        $response['data'][$key] = $value;
                    }
                }

                // Tambahkan items dan pagination
                $response['data']['items'] = $data;
                $response['data']['pagination'] = [
                    'current_page' => $data->currentPage(),
                    'from' => $data->firstItem(),
                    'last_page' => $data->lastPage(),
                    'path' => $this->getBasePath(),
                    'per_page' => $data->perPage(),
                    'to' => $data->lastItem(),
                    'total' => $data->total(),
                ];

                // Tambahkan links
                $response['links'] = [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl(),
                ];
            } else {
                $response['data'] = $data;
            }
        }

        return response()->json($response, $statusCode);
    }


    public function getBasePath()
    {
        return url()->current();
    }

    public function error($message, $statusCode = 400)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $statusCode);
    }

    public function handleResourceNotExist($model, $message = 'Resource not found', $statusCode = 404)
    {
        if ($model == null) {
            abort($statusCode, $message);
        }
    }

    public function handleErrorCondition($condition, $message = 'Resource not found', $statusCode = 404)
    {
        if ($condition) {
            abort($statusCode, $message);
        }
    }

    public function notFound($message = 'Resource not found', $statusCode = 404)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $statusCode);
    }
}
