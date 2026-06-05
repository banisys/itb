<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactFaq;
use App\Models\ContactSubject;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Class ContactFaqController
 * @package App\Http\Controllers\Admin
 */

class ContactFaqController extends Controller
{
    /**
     * @var string
     */
    protected string $model = 'App\Models\ContactFaq';
    /**
     * @var string
     */
    protected string $route = 'admin.contact-faqs';

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish(Request $request, $id): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('status', $model);

        $item = $model::findOrFail($id);
        $item->update(['status' => $request->status]);


        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);
        try {
            $faq = ContactFaq::findOrFail($id);
            $faq->delete();
        } catch (\Exception $e) {
            return response()->json(['message' => 'پرسش مورد نظر قابل حذف نیست!'], 500);
        }
        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {

        // Check authorization
        $this->authorize('_list',$this->model);

        if ($request->wantsJson()) {
            $filters = [
                'sort' => $request->input('sort', 'id|asc'),
                'q' => $request->input('q', null),
                'status' => $request->input('status', null),
                'start_date_time' => $request->input('start_date_time') ? Helper::toGregorian($request->input('start_date_time')) : null,
                'end_date_time' => $request->input('end_date_time') ? Helper::toGregorian($request->input('end_date_time')) : null,
            ];
            $per_page = Setting::get('back.perpage', 20);
            $faqs_query = $this->prepareFilters($filters);
            return $faqs_query->paginate($per_page);
        }
        $subjects = ContactSubject::select('title AS text','id as value')->whereStatus(1)->get();
        $user = Auth::user();
        return view('admin.faqs.index',['user' => $user,'subjects' => $subjects]);
    }

    /**
     * @param $filters
     * @return Builder
     */
    protected function prepareFilters($filters): Builder
    {
        if (isset($filters['sort'])) {
            list($col, $dir) = explode('|', $filters['sort']);
        } else {
            $col = 'id';
            $dir = 'asc';
        }
        $q = $filters['q'];
        $startDateTime = $filters['start_date_time'];
        $endDateTime = $filters['end_date_time'];
        $status = $filters['status'];

        return ContactFaq::with([
                'questioner' => function($query) {
                    $query->select('name','id');
                },
            ])
            ->where(function ($query) use ($q){
                if($q !== null && trim($q) !== ''){
                    $query->orWhere(function ($query) use ($q){
                        $query->whereHas('user',function ($qq) use ($q){
                            $qq->where('name','like','%'.$q.'%');
                        });
                    })
                    ->orWhere('email','like','%'.$q.'%')
                    ->orWhere('tel','like','%'.$q.'%')
                    ->orWhere('question','like','%'.$q.'%');
                }
            })
            ->where(function ($query) use ($startDateTime) {
                if ($startDateTime !== null) {
                    $query->where('created_at', '>=', $startDateTime);
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($endDateTime) {
                if ($endDateTime !== null) {
                    $query->where('created_at', '<=', $endDateTime);
                }
            })
            ->orderBy($col, $dir);
    }
}
