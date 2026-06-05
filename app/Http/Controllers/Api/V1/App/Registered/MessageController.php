<?php

namespace App\Http\Controllers\Api\V1\App\Registered;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\MessageRequest;
use App\Models\Message;
use App\Rules\XSS;
use App\Models\Seller;
use App\Models\Setting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class SbProductController
 * @package App\Http\Controllers\Seller
 */
class MessageController extends Controller
{
    /**
     * @return Application|ResponseFactory|Response
     */
    public function count()
    {
        $user = Auth::user();
        return response([
            'data' => [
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
                count(),
            ],
            'details' => [

            ]
        ]);
    }

    /**
     * @param MessageRequest $request
     * @return JsonResponse
     */
    public function message(Request $request): JsonResponse
    {
        Validator::make($request->all(), [
            'seller_id' => ['required', new XSS()],
            'subject' => ['required', 'string', 'max:191', new XSS()],
            'text' => ['required', 'string', 'max:3000', new XSS()],
        ])->validate();
        // Get request data
        $data = $request->only('subject', 'text', 'seller_id');
        $seller = Seller::findOrFail($data['seller_id']);
        $data['user_receiver_id'] = $seller->user_id;
        $data['sender_status'] = 'r';
        $data['receiver_status'] = 'u';
        $data['ip'] = $request->ip();
        // user_sender_id and sender_group
        $user = Auth::user();
        $data['user_sender_id'] = $user->id;
        $data['sender_group'] = $user->group;
        unset($data['name']);
        unset($data['email']);
        // receiver_group
        $data['receiver_group'] = 'seller';
        // Store
        Message::create($data);
        return response()->json('done!', 201);
    }

    /**
     * @param $message_id
     * @return Application|ResponseFactory|Response
     */
    public function destroy($message_id)
    {
        $user = Auth::user();
        $message = Message::findOrFail((int)$message_id);
        if ($message->user_sender_id !== $user->id && $message->user_receiver_id !== $user->id) {
            abort(404);
        }
        // 'sender_hide_status', 'receiver_hide_status'  'user_sender_id', 'user_receiver_id'
        $message->chats()->where('user_sender_id', $user->id)->update(['sender_hide_status' => 1]);
        $message->chats()->where('user_receiver_id', $user->id)->update(['receiver_hide_status' => 1]);
        if ($message->user_sender_id === $user->id) {
            $message->update(['sender_hide_status' => 1]);
        } else {
            $message->update(['receiver_hide_status' => 1]);
        }
        return response(['message' => 'done!'], 200);
    }

    /**
     * @param Request $request
     * @param $message_id
     * @return array|Application|ResponseFactory|Response
     */
    public function chats(Request $request, $message_id)
    {
        $user = Auth::user();
        $message = Message::findOrFail((int)$message_id);
        if ($message->user_sender_id !== $user->id && $message->user_receiver_id !== $user->id) {
            return response(['message' => 'دسترسی غیر مجاز!'], 403);
        }
        $chats = $message->
        chats()->
        where(function ($query) use ($user) {
            $query->
            orWhere('user_sender_id', $user->id)->
            where('sender_hide_status', 0)->
            orWhere('user_receiver_id', $user->id)->
            where('receiver_hide_status', 0);
        })->
        where('api_messages.user_sender_id', '!=', null)->
        where('api_messages.user_receiver_id', '!=', null)->
        paginate(50);
        $modified_chats = [];
        foreach ($chats as $chat) {
            $modified_chats[] = [
                'own' => $chat->user_sender_id == $user->id,
                'text' => $chat->text,
                'created_at' => $chat->created_at
            ];
        }
        if ($chats->lastPage() === $chats->currentPage()) {
            $related_status = $message->user_sender_id === $user->id ? $message->sender_hide_status : $message->receiver_hide_status;
            if (!$related_status) {
                $modified_chats[] = [
                    'own' => $message->user_sender_id == $user->id,
                    'text' => $message->text,
                    'created_at' => $message->created_at
                ];
            }
        }
        //<===========
        Message::
        where(function ($q) use ($message_id) {
            $q->where('id', $message_id)->
            orWhere('parent_id', $message_id);
        })->
        where('user_receiver_id', $user->id)->
        where('receiver_status', 'u')->
        where('receiver_hide_status', 0)->
        update([
            'receiver_status' => 'r'
        ]);
        //$message->update(['updated_at' => Carbon::now()]);
        $audience = null;
        $audience_group = null;
        if ($message->user_sender_id && $message->user_receiver_id) {
            $audience = $message->user_sender_id == $user->id ? $message->receiver : $message->sender;
            $audience_group = $message->user_sender_id == $user->id ? $message->receiver_group : $message->sender_group;
        }
        return response([
            'data' => $modified_chats,
            'details' => [
                'can_reply' => $message->can_reply,
                'subject' => $message->subject,
                'audience_group' => $audience_group,
                'audience_name' => $audience && $audience->role_id === 2 ? $audience->seller->store_name : $audience->name,
                'total' => $chats->total(),
                'lastPage' => $chats->lastPage(),
                'currentPage' => $chats->currentPage(),
            ]
        ]);
    }

    /**
     * @param Request $request
     * @param $type
     * @return Application|ResponseFactory|Response
     */
    public function index(Request $request)
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
        $col = $col === 'id' ? 'updated_at' : $col;
        $group = $request->group;
        if (!in_array($group, ['admin', 'seller', 'user']) && $group) {
            return response(['message' => 'دسترسی غیر مجاز!'], 403);
        }
        $user = Auth::user();
        $q = $request->input('q');
        $per_page = Setting::get('back.perpage', 20);
        $messages = Message::withCount(['chats'])
            ->with(['latestChat.sender', 'latestChat.receiver', 'sender', 'receiver'])
            ->with([
                'latestChat' => function ($query) {
                    $query->select(
                        'id',
                        'parent_id',
                        'user_sender_id',
                        'user_receiver_id',
                        'text',
                        'created_at',
                        'receiver_status',
                    );
                }
            ])
            ->where(function ($query) use ($q) {
                if ($q) {
                    $query
                        ->orWhere('subject', 'like', '%' . $q . '%')
                        ->orWhere('text', 'like', '%' . $q . '%');
                }
            })
            ->where(function ($query) use ($user) {
                $query->whereHas('chats', function ($subQuery) use ($user) {
                    $subQuery->where('user_sender_id', $user->id)->
                    where('sender_hide_status', 0)->
                    orWhere('user_receiver_id', $user->id)->
                    where('receiver_hide_status', 0);
                })->orWhereDoesntHave('chats')->where('user_sender_id', $user->id)->
                where('sender_hide_status', 0)->
                orWhere('user_receiver_id', $user->id)->
                where('receiver_hide_status', 0);
            })
            ->where(function ($query) use ($user) {
                $query
                    ->orWhere('user_sender_id', $user->id)
                    ->orWhere('user_receiver_id', $user->id);
            })
            ->where(function ($query) use ($group, $user) {
                if ($group) {
                    $query->
                    where('sender_group', $group)->
                    where('receiver_group', $user->group)->
                    orWhere('sender_group', $user->group)->
                    where('receiver_group', $group);
                }
            })
            ->whereNull('parent_id')
            ->whereNotNull('user_sender_id')
            ->whereNotNull('user_receiver_id')
            ->orderBy($col, $dir)
            ->paginate($per_page);
        $results = [];
        foreach ($messages as $message) {
            $audience = null;
            if ($message->user_sender_id && $message->user_receiver_id) {
                $audience = $message->user_sender_id == $user->id ? $message->receiver : $message->sender;
            }
            $indicator_message = !$message->latestChat ? $message : $message->latestChat;
            $message = [
                'id' => $message->id,
                'subject' => $message->subject,
                'last_text' => $indicator_message->text,
                'status' => $indicator_message->user_sender_id == $user->id ? 'r' : $indicator_message->receiver_status,
                'updated_at' => $message->updated_at,
                'audience_type' => $audience ? $audience->group : null,
                'audience_name' => $audience && $audience->role_id === 2 ? $audience->seller->store_name : $audience->name,
                'chats_count' => $message->chats_count,
            ];
            $results[] = $message;
        }
        $messages = $messages->toArray();
        unset($messages['data']);
        return response([
            'data' => $results,
            'details' => [
                'total' => $messages['total'],
                'lastPage' => $messages['last_page'],
                'currentPage' => $messages['current_page'],
            ]
        ]);
    }

    /**
     * @param Request $request
     * @param $message_id
     * @return Application|ResponseFactory|Response
     */
    public function reply(Request $request, $message_id)
    {
        $user = Auth::user();
        $message = Message::findOrFail((int)$message_id);
        if ($message->user_sender_id !== $user->id && $message->user_receiver_id !== $user->id) {
            return response(['message' => 'دسترسی غیر مجاز!'], 403);
        }
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'max:191'],
        ]);
        $validator->validate();
        $message->chats()->create([
            'text' => $request->text,
            'user_sender_id' => $user->id,
            'user_receiver_id' => $message->user_sender_id == $user->id ? $message->user_receiver_id : $message->user_sender_id,
        ]);
        return response(['message' => 'done'], 200);
    }
}
