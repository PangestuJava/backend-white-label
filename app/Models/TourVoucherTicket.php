<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TourVoucherTicket extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'tour_voucher_tickets';

    protected $fillable = [
        'tour_id',
        'tour_voucher_id',
        'ticket_tour_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('TourVoucherTicket')
            ->logAll()
            ->logOnlyDirty()
            ->logFillable();
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourVoucher(): BelongsTo
    {
        return $this->belongsTo(TourVoucher::class);
    }

    public function ticketTour(): BelongsTo
    {
        return $this->belongsTo(TicketTour::class);
    }
}
