<?php

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ReportException extends Exception
{
    protected $action;

    public function __construct($action = null, public $exception, int $code = 0, ?\Throwable $previous = null)
    {
        $this->action = $action;
        $this->message = $exception->getMessage();
        $this->code = $exception->getCode();
        $message = $this->getMessage();
        parent::__construct($message, $code, $previous);
    }

    /**
     * Report the exception.
     *
     * @return bool|null
     */
    public function report()
    {
        $exception = $this->exception;
        $logArray = ['file' => $exception->getFile(), 'line' => $exception->getLine(), 'message' => $exception->getMessage(),];
        Log::channel('report')->error($logArray);
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function render($request)
    {

        $exception = $this->exception;
        $this->report();
        if ($exception instanceof ModelNotFoundException) {
            return response()->json([
                'data' => @($exception->getMessage()),
                'message' => $exception->getMessage() ?? (@($exception->getMessage()) ?? 'Server Error'),
            ], 404);
        }

        if ($exception instanceof ValidationException) {
            return response()->json([
                'data' => @($exception->getMessage()),
                'message' => $exception->getMessage() ?? (@($exception->getMessage()) ?? 'request validation failed'),
            ], 422);
        }
        return response()->json(
            [
                'data' => $exception->getMessage(),
                'message' => @($exception->getMessage()) ?? trans("alert.fail.{$this->action}"),

            ],
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
