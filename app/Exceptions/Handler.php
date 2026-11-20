<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler
{
    use ApiResponses;

    /**
     * Exception class => handler method name.
     */
    protected array $handlers = [
        ValidationException::class => 'handleValidation',
        ModelNotFoundException::class => 'handleNotFound',
        NotFoundHttpException::class => 'handleNotFound',
        AuthenticationException::class => 'handleAuthentication',
        AuthorizationException::class => 'handleAuthorization',
        MethodNotAllowedHttpException::class => 'handleMethodNotAllowed',
    ];

    public function handleValidation(ValidationException $exception): array
    {
        $errors = [];

        foreach ($exception->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = [
                    'status' => 422,
                    'message' => $message,
                    'source' => $field,
                ];
            }
        }

        return $errors;
    }

    public function handleNotFound(Throwable $exception): array
    {
        $previous = $exception->getPrevious();
        $source = 'Route';

        if ($previous instanceof ModelNotFoundException) {
            $source = $previous->getModel();
        }

        return [
            [
                'status' => 404,
                'message' => 'The requested resource was not found.',
                'source' => $source,
            ],
        ];
    }

    public function handleAuthentication(AuthenticationException $exception): array
    {
        return [
            [
                'status' => 401,
                'message' => $exception->getMessage() ?: 'Unauthenticated.',
                'source' => '',
            ],
        ];
    }

    public function handleAuthorization(AuthorizationException $exception): array
    {
        return [
            [
                'status' => 403,
                'message' => $exception->getMessage() ?: 'Forbidden.',
                'source' => '',
            ],
        ];
    }

    public function handleMethodNotAllowed(MethodNotAllowedHttpException $exception): array
    {
        return [
            [
                'status' => 405,
                'message' => 'The HTTP method is not allowed for this endpoint.',
                'source' => '',
            ],
        ];
    }

    public function render(Throwable $e, Request $request): JsonResponse
    {
        $class = get_class($e);

        if (array_key_exists($class, $this->handlers)) {
            $method = $this->handlers[$class];

            return $this->error($this->$method($e));
        }

        if ($e instanceof HttpException) {
            $status = $e->getStatusCode();

            return $this->error([
                [
                    'status' => $status,
                    'message' => $e->getMessage() ?: 'HTTP error.',
                    'source' => config('app.debug') ? ($e->getFile() . ':' . $e->getLine()) : '',
                ],
            ], $status);
        }

        Log::error($e);

        return $this->error([
            [
                'status' => 500,
                'message' => config('app.debug') ? $e->getMessage() : 'Server error.',
                'source' => config('app.debug') ? ($e->getFile() . ':' . $e->getLine()) : '',
            ],
        ], 500);
    }
}