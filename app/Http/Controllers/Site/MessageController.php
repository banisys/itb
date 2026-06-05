<?php

namespace App\Http\Controllers\Site;

use App\Http\Requests\Guest\MessageRequest;
use App\Models\Message;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SiteController;

class MessageController extends SiteController
{

    /**
     * @param MessageRequest $request
     * @return JsonResponse
     */
    public function store(MessageRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('name', 'email', 'website', 'mobile', 'address', 'tel',
            'subject', 'text', 'seller_id');


        $seller = Seller::findOrFail($data['seller_id']);
        $data['user_receiver_id'] = $seller->user_id;

        $data['sender_status'] = 'r';
        $data['receiver_status'] = 'u';
        $data['ip'] = $request->ip();


        // user_sender_id and sender_group
        if (Auth::check()) {
            $user = Auth::user();
            $data['user_sender_id'] = $user->id;
            $data['sender_group'] = $user->group;

            unset($data['name']);
            unset($data['email']);
        } else {
            $data['sender_group'] = 'guest';
        }

        // receiver_group
        $data['receiver_group'] = 'seller';

        // Store
        Message::create($data);

        return response()->json([], 201);
    }

}
