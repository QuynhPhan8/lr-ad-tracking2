<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Class GeneralException.
 */
class GeneralException extends Exception
{
    public $message;

    /**
     * GeneralException constructor.
     *
     * @param  string  $message
     * @param  int  $code
     */
    public function __construct($message = '', ?Throwable $previous = null, $code = 0)
    {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Report the exception.
     */
    // public function report()
    // {
    //     $e = $this->getPrevious();
    //     if ($e) {
    //         Log::error($e);
    //     }
    // }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function render($request)
    {
        if (! $request->inertia() && $request->expectsJson()) {
            $status = 500;

            $json = [
                'message' => $this->message,
                'status' => 500,
            ];

            return response()->json($json, $status);
        }

        // All instances of GeneralException redirect back with a flash message
        // flashError in MacroServiceProvider
        return redirect()->back()->flashError($this->message);
    }
}
