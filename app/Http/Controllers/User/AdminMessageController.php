<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\UserController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Requests\User\MessageRequest;

class AdminMessageController extends UserController
{


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     */
    public function index(Request $request): View|LengthAwarePaginator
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
                    // show only messages from/to admins
                    $query
                        ->orWhere('receiver_group', 'admin')
                        ->orWhere('sender_group', 'admin');
                })
                ->whereNull('parent_id')
                ->orderBy('updated_at', 'desc')
                ->paginate($per_page);
        }

        // Load page component and modules
        $data = $this->loadPage();
        $data['user'] = $user;

        return view('user.admin-messages.index', $data);
    }


    /**
     * @param $id
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function edit($id): View|LengthAwarePaginator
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

        // only messages to/from admin could be edit and update
        if ($message->receiver_group <> 'admin' && $message->sender_group <> 'admin') {
            abort(404);
        }

        // read message
        $message->read();

        // Get conversations between seller and admin
        $conversations = Message::orWhere('id', $message->id)
            ->orWhere('parent_id', $message->id)
            ->orderBy('id', 'desc')
            ->get();

        $data['user'] = $user;
        $data['conversations'] = $conversations;
        $data['message'] = $message;

        // component_data, modules_data
        return view('user.admin-messages.edit', $data);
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

        // only messages to/from admin could be edit and update
        if ($message->receiver_group <> 'admin' && $message->sender_group <> 'admin') {
            abort(404);
        }

        // Get request data
        $data = $request->only('text');

        switch ($request->input('save')) {
            case 'unread':
                // unread messages in this conversation
                $message->unread();

                // Return view
                return redirect()->route('user.admin-messages.index');
                break;

            case 'save':
            default:
                // update object
                if (!$message->can_reply) {
                    return redirect()->route('user.admin-messages.edit', [$message->id])
                        ->with('danger', 'You can not reply on this message!');
                }

                // check text
                if (!$data['text']) {
                    return redirect()->route('user.admin-messages.edit', [$message->id])
                        ->with('danger', 'Please enter reply text!');
                }

                // set user_receiver_id
                $user_receiver_id = 3; // fake admin

                // receiver_group
                $receiver_group = 'admin';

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
                    ['link' => '<a href="' . route('user.admin-messages.edit', ['id' => $message->id]) .
                        '" class="btn btn-info btn-sm">' . __('View message') . '</a>']);
                return redirect()->route('user.admin-messages.index')->with('success', $msg);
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

    /**
     * @return View
     */
    public function create(): View
    {
        // Load page component and modules
        $data = $this->loadPage();


        // component_data, modules_data
        return view('user.admin-messages.create', $data);
    }

    /**
     * @param MessageRequest $request
     * @return RedirectResponse
     */
    public function store(MessageRequest $request): RedirectResponse
    {
        $data = $request->only('subject', 'text');
        $user = Auth::user();

        // check text
        if (!$data['subject']) {
            return redirect()->route('user.admin-messages.create')->with('danger', 'Please enter subject!');
        }

        // check text
        if (!$data['text']) {
            return redirect()->route('user.admin-messages.create')->with('danger', 'Please enter text!');
        }

        $data['user_receiver_id'] = 3; // fake admin
        $data['user_sender_id'] = $user->id;
        $data['ip'] = $request->ip();
        $data['sender_status'] = 'r';
        $data['receiver_status'] = 'u';
        $data['sender_group'] = 'user';
        $data['receiver_group'] = 'admin';

        // Create object
        $message = Message::create($data);

        // Return view
        $msg = __('Your message successfully send. Do you want to see it? :link',
            ['link' => '<a href="' . route('user.admin-messages.edit', ['id' => $message->id]) .
                '" class="btn btn-info btn-sm">' . __('View message') . '</a>']);
        return redirect()->route('user.admin-messages.index')->with('success', $msg);
    }

}
