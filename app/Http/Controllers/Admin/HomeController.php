<?php

namespace App\Http\Controllers\Admin;

use App\Events\UserLogEvent;
use App\Models\Career;
use App\Models\ContactFaq;
use App\Models\Document;
use App\Models\File;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Models\LatLonLog;
use App\Lib\CrawlerSbBot;
use App\Models\Invoice;
use App\Models\PackExt;
use App\Models\Payment;
use App\Models\SbBot;
use App\Models\SellerPayment;
use App\Models\SiteFaq;
use App\Models\User;
use Carbon\Carbon;
use ErrorException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File as LaravelFile;
use Illuminate\View\View;

class HomeController extends AdminController
{
    /**
     * @return void
     * @throws ErrorException
     */
    public function test(): void
    {
        $query = SbBot::select([
            'id',
            'user_id',
            'state',
            'crawl_per_page',
            'crawl_current_page',
            'total',
            'crawl_last_status',
            'crawl_last_message',
            'crawl_last_date'
        ])
            ->with([
                'user' => function ($query) {
                    $query->select(['id']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'website']);
                },
                'user.bot' => function ($query) {
                    $query->select(['id', 'user_id', 'currency']);
                }
            ])
            ->where('id', 9);

        $list = $query->orderBy('crawl_last_date', 'asc')->get();

        $pack = new PackExt($list, 'user_id', 200, 10);

        $crawlerSbBot = new CrawlerSbBot($pack->chunks[0]);
        $crawlerSbBot->crawlSite();
    }

    /**
     * @return LengthAwarePaginator|View
     */
    public function index(): LengthAwarePaginator|View
    {
        $user = Auth::user();
        $comments_count = $user->unpublishedCommentsCount;
        $messages_count = $user->unreadMessagesCount;
        $tickets_count = $user->unreadTicketsCount;
        $user_reports_count = $user->unreadUserReportsCount;
        $resumes_count = Career::where('status', 'p')->count();
        $contact_faqs_Count = ContactFaq::whereStatus('u')->count();
        $site_faqs_count = SiteFaq::whereStatus('u')
            ->where(function ($query) {
                $query->whereNull('answer')->orWhere('answer', '');
            })->count();
        $documents_count =
            Document::where('status', 'p')->count() +
            LatLonLog::where('status', 'p')->count() +
            File::where('status', 'p')->where('ordering', 3)->where('fileable_type', 'seller')->count();


        return view('admin.index', [
            'user' => $user,
            'comments_count' => $comments_count,
            'messages_count' => $messages_count,
            'user_reports_count' => $user_reports_count,
            'contact_faqs_Count' => $contact_faqs_Count,
            'site_faqs_count' => $site_faqs_count,
            'documents_count' => $documents_count,
            'tickets_count' => $tickets_count,
            'resumes_count' => $resumes_count,
            'payments_count' => SellerPayment::where('seen', 0)->count(),
            'invoices_count' => [
                'pending' => Invoice::where('status', 'p')->where('seen', 0)->count(),
                'rejected' => Invoice::where('status', 'r')->where('seen', 0)->count(),
                'approved' => Invoice::where('status', 'a')->where('seen', 0)->count(),
            ]
        ]);
    }


    /**
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        $user = Auth::user();

        // logout event
        event(new UserLogEvent('logout', $user));

        $user
            ->forceFill([
                'api_token' => null,
            ])
            ->save();

        Auth::logout();

        return redirect()->route('site.index');
    }


    /**
     * @param $id
     * @param Request $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function loginAs($id, Request $request): RedirectResponse
    {
        $current_user = Auth::user();
        $user = User::findOrFail($id);


        switch ($user->group) {
            case 'seller':
                $this->authorize('loginas', 'App\Models\Seller');
                break;
            default:
                $this->authorize('loginas', 'App\Models\User');
        }


        // logout event
        event(new UserLogEvent('logout', $current_user));

        // login event
        event(new UserLogEvent('login', $user, $current_user));

        //dd($user, $current_user, 'ok');

        Auth::login($user);

        if ($user->role_id == 2) {
            $type = 'seller';
        } elseif ($user->role_id == 3) {
            $type = 'user';
        } else {
            $type = 'admin';
        }

        return redirect()->route($type . '.index');
    }


    /**
     * @return Authenticatable|null
     */
    public function user(): ?Authenticatable
    {
        return Auth::user();
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function calculateEndAt(Request $request): JsonResponse
    {
        $start_at = str_replace('/', '-', $request->input('start_at') . ':00');
        $days = $request->input('days', 0);


        if (!$start_at) {
            return response()->json(['message' => __('Invalid start_at!')], 500);
        }

        $start_at_j = Helper::toGregorian($start_at);

        /*
        echo $start_at;
        echo "\n";
        echo $days;
        exit;*/

        $end_at_j = new Carbon($start_at_j);
        $end_at_j->addDays($days);

        $end_at = Helper::toJalali($end_at_j->format('Y-m-d 23:55'));


        return response()->json(['end_at' => mb_substr($end_at, 0, 16)], 200);
    }

    /**
     * @return void
     */
    public function copyRecentChanges(): void
    {
        $directories = ['app', 'config', 'database', 'resources', 'routes'];

        $basePath = base_path() . '/';
        $basePath = str_replace('\\', '/', $basePath);
        $to = '@changes/';

        foreach ($directories as $directory) {
            $itb = new \RecursiveDirectoryIterator(base_path() . '/' . $directory);

            foreach (new \RecursiveIteratorIterator($itb) as $file) {
                if ($file->isFile()) {
                    if (date('Y-m-d', $file->getMTime()) == date('Y-m-d')) {
                        $path = $file->getLinkTarget();
                        $path = str_replace('\\', '/', $path);
                        $path = str_replace($basePath, '', $path);
                        $path = explode('/', $path);
                        $toCreate = $to;
                        foreach ($path as $dir) {
                            if (LaravelFile::exists($toCreate)) {
                                $toCreate .= $dir . '/';
                            } else {
                                Storage::makeDirectory($toCreate);
                                $toCreate .= $dir . '/';
                            }
                        }
                        $toCreate = rtrim($toCreate, '/');

                        LaravelFile::copy($file->getLinkTarget(), $basePath . 'storage/app/' . $toCreate);
                    }
                }
            }
        }
    }
}
