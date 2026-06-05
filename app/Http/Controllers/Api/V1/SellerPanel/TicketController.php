<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Helpers\Helper;
use App\Http\Controllers\SellerController;
use App\Models\Setting;
use App\Models\TicketingGroup;
use App\Models\Ticket;
use App\Models\TicketingLog;
use App\Models\TicketingMessage;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class DocumentController
 * @package App\Http\Controllers\Seller
 */
class TicketController extends SellerController
{
    /**
     * @return mixed
     */
    public function departments(): mixed
    {
        return TicketingGroup::select('id AS value', 'name AS text')->where('status', 'p')->get();
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function ticket(Request $request): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'max:16000000'],
            'ticketing_group_id' => ['required'],
        ]);
        $validator->validate();
        $group = TicketingGroup::findOrFail($request->ticketing_group_id);
        //$code = rand(100000,999999);
        $ticket = Ticket::create([
            'code' => Helper::generateRandomString(4),
            'ticketing_group_id' => $group->id,
            'subject' => $request->subject,
            'user_id' => $user->id,
            'status' => 'wa',
        ]);
        $ticketingLog = TicketingLog::create([
            'explain' => 'ساخت تیکت جدید توسط کاربر',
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
        TicketingMessage::create([
            'ticket_id' => $ticket->id,
            'ticketing_group_id' => $ticket->ticketing_group_id,
            'text' => strip_tags($request->text),
            'sender_id' => $user->id,
        ]);
        return response(['message' => 'done'], 200);
    }

    /**
     * @param Request $request
     * @param $ticket_id
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function replay(Request $request, $ticket_id): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'max:16000000'],
        ]);
        $validator->validate();
        $ticket = Ticket::findOrFail($ticket_id);
        if ($ticket->user_id != $user->id) {
            abort(404);
        }
        if ($ticket->status != 'cr' && $ticket->status != 'wa') {
            $ticket->update(['status' => 'cr']);
            $ticketingLog = TicketingLog::create([
                'explain' => 'تغییر وضعیت تیکت به پاسخ کاربر توسط کاربر',
                'user_id' => $user->id,
                'ticketing_group_id' => $ticket->ticketing_group_id,
                'ticket_id' => $ticket->id,
                'status' => 'cr',
                'type' => null
            ]);
            TicketingMessage::create([
                'ticket_id' => $ticket->id,
                'ticketing_log_id' => $ticketingLog->id,
            ]);
        }
        $ticket->setMessages
        ([
            'text' => strip_tags($request->text),
            'sender_id' => $user->id
        ]);
        return response(['message' => 'done'], 200);
    }

    /**
     * @param Request $request
     * @param $ticket_id
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function close(Request $request, $ticket_id): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'score' => ['required', 'min:1', 'max:5'],
        ]);
        $validator->validate();
        $ticket = Ticket::findOrFail($ticket_id);
        if ($ticket->user_id != $user->id) {
            abort(404);
        }
        if ($ticket->status != 'c') {
            $ticket->update(['status' => 'c', 'score' => $request->score]);
            $ticketingLog = TicketingLog::create([
                'explain' => 'تغییر وضعیت تیکت به بسته شده توسط کاربر',
                'user_id' => $user->id,
                'ticketing_group_id' => $ticket->ticketing_group_id,
                'ticket_id' => $ticket->id,
                'status' => 'c',
                'type' => null
            ]);
            TicketingMessage::create([
                'ticket_id' => $ticket->id,
                'ticketing_log_id' => $ticketingLog->id,
            ]);
        }
        return response(['message' => 'done'], 200);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function tickets(Request $request): mixed
    {
        $user = Auth::user();
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q');
        $per_page = Setting::get('back.perpage', 20);
        $tickets = Ticket::withCount(['messages'])
            ->with(['latestMessage'])
            ->where(function ($query) use ($q, $request) {
                if ($q) {
                    $query
                        ->where('subject', 'like', '%' . $q . '%');
                }
                if ($request->department_id) {
                    $query
                        ->where('ticketing_group_id', $request->department_id);
                }
                if ($request->status) {
                    $query
                        ->where('status', $request->status);
                }
            })
            ->where('user_id', $user->id)
            ->orderBy($col, $dir)
            ->paginate($per_page);
        $results = [];
        foreach ($tickets as $ticket) {
            $results[] = [
                'id' => $ticket->id,
                'subject' => $ticket->subject,
                'status' => $ticket->status,
                'code' => $ticket->code,
                'seen' => $ticket->seen,
                'latest_text' => $ticket->latestMessage->text,
                'department' => $ticket->department->name,
                'messages_count' => $ticket->messages_count,
                'created_at' => $ticket->created_at,
                'updated_at' => $ticket->updated_at,
                'latest_message_created_at' => $ticket->created_at,
            ];
        }
        $tickets = $tickets->toArray();
        unset($tickets['data']);
        $tickets['data'] = $results;
        return $tickets;
    }

    /**
     * @param $ticket_id
     * @return array
     */
    public function messages($ticket_id): array
    {
        $user = Auth::user();
        $ticket = Ticket::findOrFail((int)$ticket_id);
        $ticket->update(['seen' => 1]);
        if ($ticket->user_id !== $user->id) {
            abort(404);
        }
        $messages = Ticket::findOrFail($ticket_id)->
        messages()->
        whereNull('ticketing_log_id')->
        with(['ticketingGroup'])->
        orderBy('created_at', 'desc')->
        paginate(1000);
        $modified_messages = [];
        foreach ($messages as $message) {
            $modified_messages[] = [
                'own' => $message->sender_id == $ticket->user_id,
                'sender' => $message->sender ? $message->sender->name : null,
                'text' => $message->text,
                'department' => $message->ticketingGroup ? $message->ticketingGroup->name : null,
                'created_at' => $message->created_at,
            ];
        }
        $canReply = true;
        $latestMsg = Ticket::findOrFail($ticket_id)->
        messages()->latest()->first();
        if ($latestMsg->user_id !== $user->id && $ticket->status === 'c' && $latestMsg->created_at < Carbon::now()->subDays(10)) {
            $canReply = false;
        }
        return [
            'score' => $ticket->score,
            'subject' => $ticket->subject,
            'department' => $ticket->department ? $ticket->department->name : null,
            'status' => $ticket->status,
            'created_at' => $ticket->created_at,
            'data' => $modified_messages,
            'total' => $messages->total(),
            'lastPage' => $messages->lastPage(),
            'currentPage' => $messages->currentPage(),
            'canReply' => $canReply
        ];
    }

    /************************************************/

    /**
     * @return Application|ResponseFactory|Response
     */
    public function count(): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        return response([
            'general_messages_count' => Message::
            where('sender_group', '<>', 'admin')->
            where('user_receiver_id', $user->id)->
            where('receiver_status', 'u')->
            where('receiver_hide_status', 0)->
            count(),
            'system_messages_count' => Message::
            where('sender_group', 'admin')->
            where('user_receiver_id', $user->id)->
            where('receiver_status', 'u')->
            where('receiver_hide_status', 0)->
            count()
        ]);
    }


}
