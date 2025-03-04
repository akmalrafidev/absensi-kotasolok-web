<?php

namespace App\Exceptions;

use Dotenv\Exception\ValidationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException as ValidationValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        // if ($exception instanceof ValidationValidationException) {
        //     return response()->json([
        //         'errors' => $exception->errors(),
        //     ], 422);
        // }

        // return parent::render($request, $exception);

        if ($exception instanceof ValidationValidationException) {
            $errors = $exception->errors();

            // Reformat the errors to use a "message" key
            $formattedErrors = [];
            foreach ($errors as $field => $messages) {
                $formattedErrors[] = [
                    'message' => $messages[0] // Take the first error message for simplicity
                ];
            }

            return response()->json([
                'errors' => $formattedErrors
            ], 422);
        }

        if ($this->isHttpException($exception) && $exception->getStatusCode() == 404) {
            return response()->view('errors.404', [], 404);
        }

        return parent::render($request, $exception);
    }
}
