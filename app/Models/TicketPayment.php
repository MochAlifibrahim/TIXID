<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class TicketPayment extends Model
{
    use softDeletes;
    protected $fillable = ['ticket_id', 'status', 'qrcode', 'booked_date', 'paid_date'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
