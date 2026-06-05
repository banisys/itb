<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Ticket;
use App\Models\TicketingLog;
use App\Models\TicketingMessage;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class CheckTickets
 * @package App\Console\Commands
 */
class CheckTickets extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-check:tickets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check to close the ticket if it has been in answered status for more than five days';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * @return void
     */
    public function handle(): void
    {
        $date = Carbon::now()->subDays(5)->format('Y-m-d H:i:s');

        $tickets = Ticket::query()
            ->where('updated_at', '<', $date)
            ->where('status', 'a')
            ->get();

        foreach ($tickets as $ticket) {
            $ticket->update([
                'status' => 'c'
            ]);

            $ticketingLog = TicketingLog::create([
                'explain' => 'تغییر وضعیت تیکت به بسته شده توسط سیستم',
                'user_id' => null,
                'ticketing_group_id' => $ticket->ticketing_group_id,
                'ticket_id' => $ticket->id,
                'status' => 'c',
                'type' => null
            ]);

            TicketingMessage::create([
                'ticket_id' => $ticket->id,
                'ticketing_log_id' => $ticketingLog->id,
            ]);

            Helper::sendTicketStatusOTP($ticket);
        }
    }
}
