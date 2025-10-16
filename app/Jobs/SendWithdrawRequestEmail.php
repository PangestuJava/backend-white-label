<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Withdraw;
use Illuminate\Bus\Queueable;
use App\Mail\WithdrawRequestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendWithdrawRequestEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;

    public $withdraw;

    public function __construct(User $user, Withdraw $withdraw)
    {
        $this->user = $user;

        $this->withdraw = $withdraw;
    }

    public function handle()
    {
        Mail::to($this->user->email)->send(new WithdrawRequestMail($this->withdraw));
    }
}
