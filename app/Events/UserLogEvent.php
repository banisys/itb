<?php

namespace App\Events;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class UserLogEvent
 * @package App\Events
 * January 08, 2024
 */
class UserLogEvent
{

    public string $action;
    public $subject;
    public $causer;
    public array $properties;

    public function __construct(string $action, $subject, $causer = null)
    {
        $request = Request::capture();

        $this->action = $action;
        $this->causer = $causer ? $causer : Auth::user();
        $this->subject = $subject;
        $this->properties = [
            'ip' => $request->getClientIps(),
            'user_agent' => $request->userAgent()
        ];
    }

}
