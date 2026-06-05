<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Http\Controllers\SellerController;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class SbProductController
 * @package App\Http\Controllers\Seller
 */
class MessageController extends SellerController
{
    /**
     * @param $message_id
     * @return Application|ResponseFactory|Response
     */
    public function destroy($message_id): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $message = Message::findOrFail((int)$message_id);
        if ($message->user_sender_id !== $user->id && $message->user_receiver_id !== $user->id) {
            return response(['message' => 'دسترسی غیر مجاز!'], 403);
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
    public function chats(Request $request, $message_id): Response|array|Application|ResponseFactory
    {
        $user = Auth::user();
        $message = Message::findOrFail((int)$message_id);
        if ($message->user_sender_id !== $user->id && $message->user_receiver_id !== $user->id) {
            abort(404);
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
        //<===========
        $audience = null;
        $audience_group = null;
        if ($message->user_sender_id && $message->user_receiver_id) {
            $audience = $message->user_sender_id == $user->id ? $message->receiver : $message->sender;
            $audience_group = $message->user_sender_id == $user->id ? $message->receiver_group : $message->sender_group;
        }
        return [
            'can_reply' => $message->can_reply,
            'subject' => $message->subject,
            'audience_group' => $audience_group,
            'audience_name' => $audience && $audience->role_id === 2 ? $audience->seller->store_name : $audience->name,
            'chats' => $modified_chats,
            'total' => $chats->total(),
            'lastPage' => $chats->lastPage(),
            'currentPage' => $chats->currentPage(),
        ];
    }

    /**
     * @param Request $request
     * @param $type
     * @return Application|ResponseFactory|Response
     */
    public function index(Request $request, $type)
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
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
            ->where(function ($query) use ($group, $type) {
                if ($type === 'general') {
                    $query
                        ->where('receiver_group', '<>', 'admin')
                        ->where('sender_group', '<>', 'admin');
                    if ($group) {
                        $query->
                        where('sender_group', $group)->
                        where('receiver_group', 'seller')->
                        orWhere('sender_group', 'seller')->
                        where('receiver_group', $group);
                    }
                } else {
                    $query->where('sender_group', 'admin');
                    //->orWhere('receiver_group', 'admin');
                }
            })
            ->whereNull('parent_id')
            ->whereNotNull('user_sender_id')
            ->whereNotNull('user_receiver_id')
            ->orderBy($col, $dir)
            ->paginate($per_page);
        //return $messages;
        //تعیین مخاطب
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
                'audience_type' => $audience && $audience->role_id === 2 ? 'seller' : 'user',
                'audience_name' => $audience && $audience->role_id === 2 ? $audience->seller->store_name : $audience->name,
                //'can_reply' => 1,
                'chats_count' => $message->chats_count,
            ];
            $results[] = $message;
        }
        $messages = $messages->toArray();
        unset($messages['data']);
        $messages['data'] = $results;
        return $messages;
    }

    /**
     * @param Request $request
     * @param $message_id
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function store(Request $request, $message_id): Response|Application|ResponseFactory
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

    /***********************************************/

    /**
     * @param $id
     * @return Application|Factory|View
     * @throws AuthorizationException
     */
    public function edit($id): View|Factory|Application
    {
        // Load page component and modules
        $data = $this->loadPage();
        $user = Auth::user();


        // Get object
        $message = Message::findOrFail($id);


        // Check authorization
        $this->authorize('own', $message);

        // only parent messages could be edit and update
        if ($message->parent_id) {
            abort(404);
        }

        // only messages to/from all except admin could be edit and update
        if ($message->receiver_group === 'admin' || $message->sender_group === 'admin') {
            abort(404);
        }


        // read message
        $message->read();


        // Get conversations between seller and all except admin
        $conversations = Message::orWhere('id', $message->id)
            ->orWhere('parent_id', $message->id)
            ->orderBy('id', 'desc')
            ->get();


        $data['user'] = $user;
        $data['conversations'] = $conversations;
        $data['message'] = $message;


        // component_data, modules_data
        return view('seller.user-messages.edit', $data);
    }

}
