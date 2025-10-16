<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Mail\InvoiceTransactionEventMail;
use App\Models\EventTransaction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendInvoiceTransactionEventEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $eventTransaction;

    public function __construct(EventTransaction $eventTransaction)
    {
        $this->eventTransaction = $eventTransaction;
    }

    public function handle()
    {
        Mail::to($this->eventTransaction->participants->first()->email)->send(new InvoiceTransactionEventMail($this->eventTransaction));
    }
}
