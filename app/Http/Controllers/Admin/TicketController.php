<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use App\Models\TicketingGroup;
use App\Models\Ticket;
use App\Models\TicketingLog;
use App\Models\TicketingMessage;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TicketController extends AdminController
{
    protected $model = 'App\Models\Ticket';

    /**
     * @param $ticket_id
     * @param Request $request
     * @return ResponseFactory|Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function refer($ticket_id, Request $request): ResponseFactory|Response
    {
        $user = Auth::user();
        $this->authorize('update', $this->model);
        Validator::make($request->all(), [
            'explain' => ['nullable', 'max:1300'],
            'ticketing_group_id' => ['required']
        ])->validate();
        $ticket = Ticket::findOrFail($ticket_id);
        if (!$user->ticketingGroups()->where('id', $ticket->ticketing_group_id)->exists()) {
            return response(['message' => 'این تیکت مربوط به بخش شما نمی باشد، لذا نمی توانید آن را تغییر دهید یا پیامی ارسال کنید!'], 403);
        }
        if ($ticket->ticketing_group_id === $request->ticketing_group_id) {
            return response([], 200);
        }
        $ticket->update([
            'ticketing_group_id' => $request->ticketing_group_id,
            'status' => 'ui',
        ]);
        $ticketingLog = TicketingLog::create([
            'user_id' => $user->id,
            'explain' => $request->explain,
            'ticket_id' => $ticket->id,
            'ticketing_group_id' => $ticket->ticketing_group_id,
            'status' => $ticket->status,
            'type' => null
        ]);
        TicketingMessage::create([
            'ticket_id' => $ticket->id,
            'ticketing_log_id' => $ticketingLog->id,
        ]);
        return response([], 200);
    }

    /**
     * @param Request $request
     * @return array|View
     * @throws AuthorizationException
     */
    public function index(Request $request): array|View
    {
        $user = Auth::user();
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            $ticketing_group_ids = $user->TicketingGroups()->pluck('id')->toArray();
            $referred_ticket_ids = $user->TicketingLogs()->whereIntegerNotInRaw('ticketing_group_id', $ticketing_group_ids)->pluck('ticket_id')->toArray();
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q');
            $per_page = Setting::get('back.perpage', 20);
            $tickets = Ticket::
            where(function ($query) use ($request, $ticketing_group_ids, $referred_ticket_ids) {
                if ($request->user_id) {
                    $query->where('user_id', $request->user_id);
                }
                if ($request->status) {
                    $query->where('status', $request->status);
                }
                if ($request->department_id) {
                    $query->where('ticketing_group_id', $request->department_id);
                }
                if ($request->score) {
                    $query->where('score', $request->score);
                }
            })->where(function ($query) use ($request, $ticketing_group_ids, $referred_ticket_ids) {
                if ($request->refer_type && $request->refer_type === 'referred') {
                    $query->whereIn('id', $referred_ticket_ids);
                } elseif ($request->refer_type && $request->refer_type === 'not_referred') {
                    $query->whereIn('ticketing_group_id', $ticketing_group_ids);
                } else {
                    $query->whereIn('ticketing_group_id', $ticketing_group_ids);
                    $query->orWhereIn('id', $referred_ticket_ids);
                }
            })->
            withCount(['messages'])->
            with(['latestMessage'])->
            where(function ($query) use ($q) {
                if ($q) {
                    if (stripos($q, 'code:') === 0) {
                        $query->where('code', substr($q, 5));
                    } else {
                        $query
                            ->where('subject', 'like', '%' . $q . '%');
                    }
                }
            })->
            orderBy($col, $dir)->
            paginate($per_page);
//            with_history
            $results = [];
            foreach ($tickets as $ticket) {
                $results[] = [
                    'id' => $ticket->id,
                    'code' => $ticket->code,
                    'score' => $ticket->score,
                    'subject' => $ticket->subject,
                    'owner' => $ticket->owner,
                    'owner_type' => $ticket->owner->group,
                    'status' => $ticket->status,
                    'latest_text' => $ticket->latestMessage->text,
                    'store_info' => $ticket->owner->seller,
                    'created_at' => $ticket->created_at,
                    'updated_at' => $ticket->updated_at,
                    'latest_message_created_at' => $ticket->latestMessage->created_at,
                    'department' => $ticket->department->name,
                    'department_id' => $ticket->department->id,
                    'messages_count' => $ticket->messages_count,
                ];

                //  updated_at latest_message_created_at
            }
            $tickets = $tickets->toArray();
            unset($tickets['data']);
            $tickets['data'] = $results;
            $tickets['unreadTicketsCount'] = $user->unreadTicketsCount;
            return $tickets;
        }
        //$users = User::whereNotIn('role_id', [2, 3])->select('name', 'id AS value')->get();
        $user = Auth::user();
        $departments = TicketingGroup::select('id AS value', 'name AS text')->where('status', 'p')->get();
        return view('admin.tickets.index', compact('user', 'departments'));
    }

    /**
     * @param Request $request
     * @param $ticket_id
     * @return array
     * @throws AuthorizationException
     */
    public function messages(Request $request, $ticket_id): array
    {
        $this->authorize('_list', $this->model);
        $ticket = Ticket::findOrFail($ticket_id);
        $messages = $ticket->
        messages()->
        where(function ($query) use ($request) {
            //mixed nh wh
            if ($request->show_type == 'om') {
                $query->whereNull('ticketing_log_id');
            }
            if ($request->show_type == 'oh') {
                $query->whereNotNull('ticketing_log_id');
            }
        })->
        with(['ticketingGroup'])->
        orderBy('id', 'desc')->
        paginate(5);
        $modified_messages = [];
        foreach ($messages as $message) {
            if ($message->ticketingLog) {
                $modified_messages[] = [
                    'log' => true,
                    'data' => [
                        'changer' => $message->ticketingLog->changer ? $message->ticketingLog->changer->name : 'سیستم',
                        'department' => $message->ticketingLog->department->name,
                        'status' => $message->ticketingLog->status,
                        'explain' => $message->ticketinglog->explain,
                        'created_at' => $message->ticketingLog->created_at,
                    ]
                ];
            } else {
                $modified_messages[] = [
                    'log' => false,
                    'data' => [
                        'own' => $message->sender_id !== $ticket->user_id,
                        'sender' => $message->sender ? $message->sender->name : null,
                        'text' => $message->text,
                        'department' => $message->ticketingGroup ? $message->ticketingGroup->name : null,
                        'created_at' => $message->created_at,
                    ]
                ];
            }
        }
        return [
            'data' => $modified_messages,
            'total' => $messages->total(),
            'lastPage' => $messages->lastPage(),
            'currentPage' => $messages->currentPage(),
            'ticket' => [
                'status' => $ticket->status,
                'department' => $ticket->department->name,
                'department_id' => $ticket->department->id,
                'messages_count' => $ticket->messages_count,
            ]
        ];
    }

    /**
     * @param Request $request
     * @param $ticket_id
     * @return ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function status(Request $request, $ticket_id): ResponseFactory|Response
    {
        $this->authorize('update', $this->model);
        $user = Auth::user();
        $ticket = Ticket::findOrFail((int)$ticket_id);
        $status = $request->status;
        if (!in_array($request->status, ['ui', 'c'])) {
            return response(['message' => 'وضعیت نامعتبر!'], 403);
        }
        if ($status === 'ui' && $ticket->status === 'ui') {
            return response(['message' => 'وضعیت کنونی تیکت در حال بررسی می باشد!'], 403);
        }
        if ($status === 'c' && $ticket->status === 'c') {
            return response(['message' => 'وضعیت کنونی تیکت بسته شده می باشد!'], 403);
        }
        if (!$user->ticketingGroups()->where('id', $ticket->ticketing_group_id)->exists()) {
            return response(['message' => 'این تیکت مربوط به بخش شما نمی باشد، لذا نمی توانید آن را تغییر دهید یا پیامی ارسال کنید!'], 403);
        }
        $ticket->update(['status' => $request->status]);
        if ($request->status === 'ui') {
            $msg = 'درحال بررسی';
        } else {
            $msg = 'بسته شده';
        }
        $ticketingLog = TicketingLog::create([
            'explain' => 'تغییر وضعیت تیکت به '.$msg.' توسط ادمین',
            'user_id' => $user->id,
            'ticketing_group_id' => $ticket->ticketing_group_id,
            'ticket_id' => $ticket->id,
            'status' => $ticket->status,
            'type' => null
        ]);
        TicketingMessage::create([
            'ticket_id' => $ticket->id,
            'ticketing_log_id' => $ticketingLog->id,
        ]);
        Helper::sendTicketStatusOTP($ticket);
        return response(['msg' => 'done!'], 200);
    }

    /**
     * @param Request $request
     * @param $ticket_id
     * @return Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function reply(Request $request, $ticket_id): Response
    {
        $this->authorize('create', $this->model);
        $user = Auth::user();
        Validator::make($request->all(), [
            'text' => ['required', 'max:16000000'],
        ])->validate();
        $ticket = Ticket::findOrFail((int)$ticket_id);
        if (!$user->ticketingGroups()->where('id', $ticket->ticketing_group_id)->exists()) {
            return response(['message' => 'این تیکت مربوط به بخش شما نمی باشد، لذا نمی توانید آن را تغییر دهید یا پیامی ارسال کنید!'], 403);
        }
        if ($ticket->status != 'a') {
            $ticket->update(['status' => 'a']);
            $ticketingLog = TicketingLog::create([
                'explain' => 'تغییر وضعیت تیکت به پاسخ داده شده توسط ادمین',
                'user_id' => $user->id,
                'ticketing_group_id' => $ticket->ticketing_group_id,
                'ticket_id' => $ticket->id,
                'status' => 'a',
                'type' => null
            ]);
            TicketingMessage::create([
                'ticket_id' => $ticket->id,
                'ticketing_log_id' => $ticketingLog->id,
            ]);
            Helper::sendTicketStatusOTP($ticket);
        }
        $ticket->setMessages([
            'text' => $request->text,
            'sender_id' => $user->id,
            'status' => 'a'
        ]);
        $ticket->update(['seen' => 0]);
        // wa: waiting for an answer,
        // ui: under investigation,
        // cr: customer response,
        // a: answered,
        // c: closed
        return response(['message' => 'done'], 200);
    }

    /**
     * @param $id
     * @return Response
     * @throws AuthorizationException
     */
    public function destroy($id): Response
    {
        $user = Auth::user();
        $this->authorize('delete', $this->model);
        $ticket = Ticket::findOrFail($id);
        if (!$user->ticketingGroups()->where('id', $ticket->ticketing_group_id)->exists()) {
            return response(['message' => 'این تیکت مربوط به بخش شما نمی باشد، لذا نمی توانید آن را تغییر دهید یا پیامی ارسال کنید!'], 403);
        }
        $ticket->logs()->delete();
        $ticket->messages()->delete();
        $ticket->delete();
        return response(['message' => 'done'], 200);
    }
}
