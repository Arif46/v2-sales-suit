<?php

namespace App\Exceptions;

use Auth;
use Exception;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    
    public function  report(Throwable $exception)
    {
        parent::report($exception);
    }

    public function render($request, Throwable $exception)
    {
        if ($this->isHttpException($exception)) {
            switch ($exception->getStatusCode()) {
                case 404:
                    return redirect()->route('notfound');
                    break;
                case 500:
                    return redirect()->route('notfound');
                    break;              
                default:
                    return $this->renderHttpException($exception);
                    break;
            }
        }else{
            if ($exception instanceof \Spatie\Permission\Exceptions\UnauthorizedException) {
                return redirect()->route('notfound');
            }elseif ($exception instanceof TokenMismatchException) {
                Auth::guard($request->segment(1))->logout();
                return redirect(url('/'.$request->segment(1)))->with('error', 'Page session expired. Please try again');
            }
            return parent::render($request, $exception);
        }

        

        
    }
    /*public function render($request, Exception $exception)
    {
        return parent::render($request, $exception);
    }*/
}
