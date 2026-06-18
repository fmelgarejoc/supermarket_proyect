<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notif_notifications';
    
    protected $fillable = [
        'notification_type',
        'recipient_type',
        'recipient_id',
        'subject',
        'content',
        'reference_type',
        'reference_id',
        'status',
        'sent_at',
        'error_message'
    ];
    
    protected $casts = [
        'sent_at' => 'datetime'
    ];
}