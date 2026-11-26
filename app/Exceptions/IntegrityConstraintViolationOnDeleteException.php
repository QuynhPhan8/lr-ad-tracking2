<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;
use Throwable;

class IntegrityConstraintViolationOnDeleteException extends Exception
{
    public $message;

    public function __construct(?Throwable $previous = null, string $message = null)
    {
        $message = filled($message) ? $message : __('Không thể xoá đối tượng đang được sử dụng ở những dữ liệu khác.');
        $code = 23000;
        parent::__construct($message, $code, $previous);
    }

    /**
     * Report the exception.
     */
    public function report()
    {
        $e = $this->getPrevious();
        if ($e) {
            Log::error($e);
        }
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render($request)
    {
        // All instances of GeneralException redirect back with a flash message
        // flashError in MacroServiceProvider
        return redirect()->back()->flashError($this->message);
    }
}
