<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactFaq;
use App\Models\ContactSubject;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiteFaq;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class SiteFaqController
 * @package App\Http\Controllers\Admin
 */

class SiteFaqController extends Controller
{
    /**
     * @var string
     */
    protected string $model = 'App\Models\SiteFaq';
    /**
     * @var string
     */
    protected string $route = 'admin.site-faqs';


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
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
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
                'department_id' => $request->input('department_id',null),
                'subject_id' => $request->input('subject_id',null)
            ];
            $per_page = Setting::get('back.perpage', 20);
            $faqs_query = $this->prepareFilters($filters);
            return $faqs_query->paginate($per_page);
        }

        $subjects = ContactSubject::select('title AS text','id as value')->whereStatus(1)->get();
        $user = Auth::user();
        return view('admin.site-faqs.index',['user' => $user,'subjects' => $subjects]);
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
        $contact_subject_id = $filters['subject_id'];
        $status = $filters['status'];

        return SiteFaq::with([
            'subject' => function($query){
                $query->select(['title AS text','id as value','id']);
            },
            'creator' => function($query) {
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
                        ->orWhere('question','like','%'.$q.'%')
                        ->orWhere('answer','like','%'.$q.'%');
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
            ->where(function ($query) use ($contact_subject_id) {
                if ($contact_subject_id !== null) {
                    $query->where('subject_id', $contact_subject_id);
                }
            })
            ->orderBy($col, $dir);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validateArray = [
            'question' => 'required|min:20',
            'answer' => 'required|min:20',
            'subject_id' => 'required',
        ];
        $request->validate($validateArray);

        $user = Auth::user();
        if ($request->faqId && !isset($request->new)){
            $faq = SiteFaq::whereId($request->faqId)->first();
            if ($faq){
                $faq->subject_id = $request->subject_id;
                $faq->answer = $request->answer;
                $faq->creator_id = $user ? $user->id : null;
                $faq->save();
            }else{
                return response()->json(['message' => 'شناسه پرسش معتبر نیست'], 404);
            }
        }else{
            $contactFaq = ContactFaq::whereId($request->faqId)->first();
            SiteFaq::create([
                'question' => $request->question,
                'answer' => $request->answer,
                'subject_id' => $request->subject_id,
                'creator_id' => $user ? $user->id : null
            ]);
            if ($contactFaq){
                $contactFaq->status = 1;
                $contactFaq->save();
            }
        }
        return response()->json([], 200);
    }
}
