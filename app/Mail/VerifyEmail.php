<?php

namespace App\Mail;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Morilog\Jalali\Jalalian;

class VerifyEmail extends Mailable
{

    use Queueable, SerializesModels;

    public $user;
    public $time;
    public $ip;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user)
    {
        $request = Request::capture();
        $this->user = $user;
        $this->time = Jalalian::fromCarbon(Carbon::now())->format('Y-m-d H:i:s');
        $this->ip = $request->ip();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->markdown('emails.email.verify')
            ->subject($this->user->activation_code . ' ' . 'کد فعال سازی ایمیل شما در سایت آی تی بازار');
    }

}
