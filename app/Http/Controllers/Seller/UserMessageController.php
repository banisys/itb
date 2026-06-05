<?php


namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\MessageRequest;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\Message;
use Illuminate\Http\Request;

class UserMessageController extends SellerController
{
    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $user = Auth::user();

        if ($request->wantsJson()) {
            $q = $request->input('q', null);
            $per_page = Setting::get('back.perpage', 20);
            $receiver_status = $request->input('receiver_status', null);

            return Message::withCount(['chats'])
                ->with(['latestChat.sender', 'latestChat.receiver', 'sender', 'receiver'])
                ->where(function ($query) use($q) {
                    // search
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int) substr($q, 3));
                        } else {
                            $query
                                ->orWhere('subject', 'like', '%' . $q . '%')
                                ->orWhere('text', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->where(function ($query) use ($user) {
                    // show only user messages
                    $query
                        ->orWhere('user_sender_id', $user->id)
                        ->orWhere('user_receiver_id', $user->id);
                })
                ->where(function ($query) use ($receiver_status, $user) {
                    // filter on status
                    if ($receiver_status !== null) {
                        $query
                            ->orWhere(function ($query) use ($user, $receiver_status) {
                                $query
                                    ->where('user_sender_id', $user->id)
                                    ->where('sender_status', $receiver_status);
                            })->orWhere(function ($query) use ($user, $receiver_status) {
                                $query
                                    ->where('user_receiver_id', $user->id)
                                    ->where('receiver_status', $receiver_status);
                            });
                    }
                })
                ->where(function ($query) {
                    // show only messages from/to all groups except admin
                    $query
                        ->where('receiver_group', '<>', 'admin')
                        ->where('sender_group', '<>', 'admin');
                })
                ->whereNull('parent_id')
                ->orderBy('updated_at', 'desc')
                ->paginate($per_page);
        }

        // Load page component and modules
        $data = $this->loadPage();
        $data['user'] = $user;

        return view('seller.user-messages.index', $data);
    }


    /**
     * @param $id
     * @return Factory|View|Application
     * @throws AuthorizationException
     */
    public function edit($id): Factory|View|Application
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

    /**
     * @param MessageRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(MessageRequest $request, $id): RedirectResponse
    {
        // Get object
        $message = Message::findOrFail($id);
        $user = Auth::user();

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

        // Get request data
        $data = $request->only('text');

        switch ($request->input('save')) {
            case 'unread':
                // unread messages in this conversation
                $message->unread();

                // Return view
                return redirect()->route('seller.user-messages.index');
                break;

            case 'save':
            default:
                // update object
                if (!$message->can_reply) {
                    return redirect()->route('seller.user-messages.edit', [$message->id])
                        ->with('danger', 'You can not reply on this message!');
                }

                // check text
                if (!$data['text']) {
                    return redirect()->route('seller.user-messages.edit', [$message->id])
                        ->with('danger', 'Please enter reply text!');
                }


                // set user_receiver_id
                $userIds = [$user->id];
                if (in_array($message->user_receiver_id, $userIds)) {
                    $user_receiver_id = $message->user_sender_id;
                } else {
                    $user_receiver_id = $message->user_receiver_id;
                }

                // receiver_group
                $receiver = User::find($user_receiver_id);
                if ($receiver) {
                    $receiver_group = $receiver->group;
                } else {
                    $receiver_group = 'guest';
                }


                Message::create([
                    'parent_id' => $message->id,
                    'user_sender_id' => $user->id,
                    'user_receiver_id' => $user_receiver_id,
                    'subject' => '',
                    'ip' => $request->ip(),
                    'text' => $data['text'],
                    'sender_status' => 'r',
                    'receiver_status' => 'u',
                    'sender_group' => $user->group,
                    'receiver_group' => $receiver_group,
                ]);


                // set parent message as unread for receiver user
                $whoami = $message->whoAmI();
                if (in_array($whoami, ['sender', 'receiver'])) {
                    if ($whoami === 'sender') {
                        $message->receiver_status = 'u';
                    } else {
                        $message->sender_status = 'u';
                    }
                    $message->save();
                }


                // Return view
                $msg = __('Your message successfully send. Do you want to see it? :link',
                    ['link' => '<a href="' . route('seller.user-messages.edit', ['id' => $message->id]) .
                        '" class="btn btn-info btn-sm">' . __('View message') . '</a>']);
                return redirect()->route('seller.user-messages.index')->with('success', $msg);
        }

    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bRead(Request $request): JsonResponse
    {
        $ids = $request->input('ids');

        Message::find($ids)->each(function ($message, $key) {
            // Check authorization
            $this->authorize('own', $message);

            $message->read();
        });

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bUnread(Request $request): JsonResponse
    {
        $ids = $request->input('ids');

        Message::find($ids)->each(function ($message, $key) {
            // Check authorization
            $this->authorize('own', $message);

            $message->unread();
        });

        return response()->json([], 200);
    }

}
