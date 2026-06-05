<?php

namespace App\Exceptions;

use App\Lib\Traits\GetCategoriesTrait;
use Exception;
use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Lib\Traits\GetActiveSellersCountTrait;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Class Handler
 * @package App\Exceptions
 */
class Handler extends ExceptionHandler
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;

    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    protected $redirect;
    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];


    /**
     * @param Exception|Throwable $e
     * @throws Throwable
     */
    public function report(Exception|Throwable $e)
    {
        parent::report($e);

        if ($e instanceof NotFoundHttpException) {
            View::share([
                'categories' => $this->getCategories(),
                'active_sellers_count' => $this->getActiveSellersCount(),
            ]);
        };

        /*
        if ($exception instanceof NotFoundHttpException) {
            //abort(410);
            $request = Request::capture();

            $redirect = Redirect::select('id', 'destination', 'request_ips')->where('request', URL::current())->first();

            //dd($request->server);

            if (!$redirect) {
                Redirect::create([
                    'request' => URL::current(),
                    'status_code' => '404',
                    'http_referer' => $request->server->get('HTTP_REFERER'),
                    'request_ips' => json_encode([$request->server->get('REMOTE_ADDR') => 1]),
                ]);
            } else {
                $ips = json_decode($redirect->request_ips, true);
                $ips[$request->server->get('REMOTE_ADDR')] = 1;
                $redirect->request_ips = json_encode($ips);
                $redirect->save();

                if ($redirect->destination) {
                    $this->redirect = $redirect;
                }
            }
        }*/
    }

    /**
     * @param Request $request
     * @param Throwable $e
     * @return Response
     * @throws Throwable
     */
    public function render($request, Throwable $e): Response
    {
        /*if ($this->redirect) {
            return redirect($this->redirect->destination, 301);
        }*/

        /**
         * $exceptionName = class_basename($exception);
         * if($exceptionName == 'TokenMismatchException') {
         * $return = [
         * 'message' => 'فرم منقضی شده است. صفحه را دوباره بارگذاری نمائید.',
         * 'status_code' => 403,
         * ];
         * } elseif($exceptionName == 'ThrottleRequestsException') {
         * $return = [
         * 'message' => 'تعداد درخواستها بیش از حد مجاز!',
         * 'status_code' => 429,
         * ];
         * } elseif($exceptionName == 'MethodNotAllowedHttpException') {
         * $return = [
         * 'message' => 'درخواست غیر مجاز!',
         * 'status_code' => 405,
         * ];
         * } elseif($exceptionName == 'NotFoundHttpException') {
         * $return = [
         * 'message' => 'صفحه مورد نظر یافت نشد!',
         * 'status_code' => 404,
         * ];
         * } elseif($exceptionName == 'MaintenanceModeException') {
         * $return = [
         * 'message' => 'آی تی بازار در حال بروزرسانی است. بزودی برمیگردیم...',
         * 'status_code' => 503,
         * ];
         * } elseif($exceptionName == 'AuthenticationException' || $exceptionName == 'ValidationException') {
         * // TODO: Translate `The given data was invalid` here.
         * return parent::render($request, $exception);
         * }
         *
         * if(isset($return)) {
         * if($request->expectsJson()) {
         * return response()->json(['message' => $return['message']], $return['status_code']);
         * }
         *
         * return redirect()->back()->withDanger($return['message'])->withInput();
         * }
         */

        if ($e instanceof HttpException && $e->getStatusCode() == 429) {
            return response()->json([
                'message' => 'درخواست های شما بیش از حد مجاز است!',
                'code' => 429
            ], 429)->withHeaders($e->getHeaders());
        }

        return parent::render($request, $e);
    }
}
