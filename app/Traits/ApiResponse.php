<?php

namespace App\Traits;

/**
 * Trait API response
 */
trait ApiResponse
{
    /**
     * @param string $message
     * @param array $data
     * @param  int $status
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    private function jsonResponse(string $message, array $data = [], int $status = 200)
    {
        return response([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    /**
     * @param string $message
     * @param array $data
     * @param int $status
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    protected function replySuccess(string $message, array $data = [], int $status = 200)
    {
        return $this->jsonResponse($message, $data, $status);
    }

    /**
     * @param string $message
     * @param array $data
     * @param array $meta
     * @param int $status
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    protected function replyWithMeta(string $message, array $data = [], array $meta = [], int $status = 200)
    {
        return response([
            'success' => true,
            'data'    => $data,
            'meta'    => $meta,
            'message' => $message,
        ], $status);
    }

    /**
     * @param string $message
     * @param int $status
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    protected function replyFailure(string $message, array $data = [], int $status = 422)
    {
        return $this->jsonResponse($message, $data,  $status);
    }
}
