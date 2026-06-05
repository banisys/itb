<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Http\Requests\Admin\MessageRequest;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class MessageController
 * @package App\Http\Controllers\Admin
 */
class MessageController extends AdminController
{

    protected $model = 'App\Models\Message';
    protected $route = 'admin.messages';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        $user = Auth::user();

        if ($request->wantsJson()) {
            $q = $request->input('q', null);
            $per_page = Setting::get('back.perpage', 20);
            $group = $request->input('group', null);
            $type = $request->input('type', null);
            $receiver_status = $request->input('receiver_status', null);
            $user_id = $request->input('user_id', null);

            $userIds = [3, $user->id]; // fake admin and me

            $messages = Message::withCount(['chats'])
                ->with(['latestChat.sender', 'latestChat.receiver',
                    'sender.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name', 'alias');
                    },
                    'receiver.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name', 'alias');
                    }])

                // only messages not user-reports
                ->whereDoesntHave('userReport')

                ->where(function ($query) use ($q) {
                    // search
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            // name - email - subject - text
                            $query
                                ->orWhere('subject', 'like', '%' . $q . '%')
                                ->orWhere('text', 'like', '%' . $q . '%');
                        }
                    }
                })

                ->where(function ($query) use ($userIds) {
                    // show only user messages and fake admin messages with id:3
                    $query
                        ->orWhereIn('user_sender_id', $userIds)
                        ->orWhereIn('user_receiver_id', $userIds);
                })

                ->where(function ($query) use ($group, $userIds) {
                    // filter on group
                    if ($group !== null) {
                        $query
                            ->orWhere(function ($query) use ($group, $userIds) {
                                $query
                                    ->whereIn('user_sender_id', $userIds)
                                    ->where('receiver_group', $group);
                            })
                            ->orWhere(function ($query) use ($group, $userIds) {
                                $query
                                    ->whereIn('user_receiver_id', $userIds)
                                    ->where('sender_group', $group);
                            });
                    }
                })

                ->where(function ($query) use ($receiver_status, $userIds) {
                    // filter on status
                    if ($receiver_status !== null) {
                        $query
                            ->orWhere(function ($query) use ($userIds, $receiver_status) {
                                $query
                                    ->whereIn('user_sender_id', $userIds)
                                    ->where('sender_status', $receiver_status);
                            })->orWhere(function ($query) use ($userIds, $receiver_status) {
                                $query
                                    ->whereIn('user_receiver_id', $userIds)
                                    ->where('receiver_status', $receiver_status);
                            });
                    }
                })

                ->where(function ($query) use ($user_id) {
                    // filter on user_id
                    if ($user_id !== null) {
                        $query
                            ->orWhere('user_sender_id', $user_id)
                            ->orWhere('user_receiver_id', $user_id);
                    }
                })

                // filter on type
                ->where(function ($query) use ($type) {
                    if ($type == 's') {
                        $query->where('user_sender_id', 3);
                    } else {
                        $query->where('user_sender_id', '<>' , 3);
                    }
                })

                ->whereNull('parent_id')
                ->orderBy('updated_at', 'desc')
                ->paginate($per_page);

            return $messages;
        }



        $allRoles = Role::select('id as value', 'name as text')->get();
        $allStates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();
        $allCities = City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get();


        return view($this->route . '.index',
            [
                'allRoles' => $allRoles,
                'allStates' => $allStates,
                'allCities' => $allCities,
                'user' => $user,
            ]);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get login admin
        $user = Auth::user();


        $conversations = new Collection();
        if ($item) {
            // Get conversations
            $conversations = Message::orWhere('id', $item->id)
                ->orWhere('parent_id', $item->id)
                ->orderBy('id', 'desc')
                ->get();
        }


        return [
            'user' => $user,
            'conversations' => $conversations,
        ];
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): array|View
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }


    /**
     * @param $id
     * @return View|array
     * @throws AuthorizationException
     */
    public function edit($id): View|array
    {
        list($data, $mergeData) = parent::edit1($id);

        $message = $data['message'];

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
        $data['message']->read();

        return view($this->route . '.edit', $data, $mergeData);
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
     * @param MessageRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(MessageRequest $request, $id): RedirectResponse
    {
        // Get object
        $message = Message::findOrFail($id);


        // Check authorization
        $this->authorize('create', $message);
        $this->authorize('own', $message);

        // only parent messages could be edit and update
        if ($message->parent_id) {
            abort(404);
        }

        // only messages to/from admin could be edit and update
        if ($message->receiver_group <> 'admin' && $message->sender_group <> 'admin') {
            abort(404);
        }

        $user = Auth::user();


        // Get request data
        $data = $request->only('text', 'reply_as');


        $listRoute = $message->userReport ? 'admin.user-reports.index' : 'admin.messages.index';

        switch ($request->input('save')) {
            case 'unread':
                // unread messages in this conversation
                $message->unread();

                // Return view
                return redirect()->route($listRoute);
                break;

            case 'save':
            default:
                // check text
                if (!$data['text']) {
                    return redirect()->route('admin.messages.edit', [$message->id])
                        ->with('danger', 'Please enter reply text!');
                }

                // user_sender_id
                switch ($data['reply_as']) {
                    case 'me':
                        $user_sender_id = $user->id;
                        break;
                    case 'admin':
                        $user_sender_id = 3; // fake admin
                        break;
                    default:
                        return redirect()->route('admin.messages.edit', [$message->id])
                            ->with('danger', 'Please enter a valid reply as!');
                }

                // set user_receiver_id
                $userIds = [$user->id, 3];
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


                // Update object
                Message::create([
                    'parent_id' => $message->id,
                    'user_sender_id' => $user_sender_id,
                    'user_receiver_id' => $user_receiver_id,
                    'subject' => '',
                    'ip' => '',
                    'text' => $data['text'],
                    'sender_status' => 'r',
                    'receiver_status' => 'u',
                    'sender_group' => 'admin',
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
                    ['link' => '<a href="' . route('admin.messages.edit', ['message' => $message->id]) .
                        '" class="btn btn-info btn-sm">' . __('View message') . '</a>']);
                return redirect()->route($listRoute)->with('success', $msg);
        }
    }


    /**
     * @param MessageRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(MessageRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('user_receiver_id', 'subject', 'text', 'can_reply');


        // user_sender_id
        $user = Auth::user();
        switch ($request->input('send_as')) {
            case 'me':
                $user_sender_id = $user->id;
                break;
            case 'admin':
                $user_sender_id = 3; // fake admin
                break;
            default:
                return redirect()->route('admin.messages.create')->with('danger', 'Please enter a valid sender!');
        }
        $data['user_sender_id'] = $user_sender_id;

        if (!isset($data['can_reply'])) {
            $data['can_reply'] = 0;
        }

        $data['sender_status'] = 'r';
        $data['sender_group'] = 'admin';
        $data['receiver_status'] = 'u';
        $user_reciecer = User::find($data['user_receiver_id']);
        if (!$user_reciecer) {
            return redirect()->route('admin.messages.create')->with('danger', 'Please enter a valid receiver!');
        }
        $data['receiver_group'] = $user_reciecer->group;

        // Create object
        $message = Message::create($data);

        return $this->redirect($request, $message->id, true);
    }
}
