<?php

namespace App\Exceptions;

use Exception;
use Log;
use Throwable;

/**
 * Class GeneralException.
 */
class GeneralCrudException extends Exception
{
    public $message;

    public function __construct(
        $action,
        $subject = '',
        ?Throwable $previous = null,
        $code = 0
    ) {
        $message = '';
        switch ($action) {
            case 'create':
                $message = __('admin.alert.create_general_error', ['name' => strtolower($subject)]);
                break;
            case 'update':
                $message = __('admin.alert.update_general_error', ['name' => strtolower($subject)]);
                break;
            case 'delete':
                $message = __('admin.alert.delete_general_error', ['name' => strtolower($subject)]);
                break;
            case 'restore':
                $message = __('admin.alert.restore_general_error', ['name' => strtolower($subject)]);
                break;
            default:
                $message = __('admin.alert.'.$action.'_general_error', ['name' => strtolower($subject)]);
                break;
        }
        parent::__construct($message, $code, $previous);
    }

    /**
     * Report the exception.
     *
     * !BUG: Không log error khi chạy unit test
     * phải tự log error trong catch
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
     * @return \Illuminate\Http\Response
     */
    public function render($request)
    {
        // All instances of GeneralException redirect back with a flash message
        // flashError in MacroServiceProvider
        return redirect()->back()->flashError($this->message);
    }
}
