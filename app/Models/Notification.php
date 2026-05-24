<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id', 'type', 'title', 'body', 'link',
        'is_read', 'read_at', 'notifiable_type', 'notifiable_id',
    ];

    protected $casts = ['is_read' => 'boolean', 'read_at' => 'datetime'];

    public function user()       { return $this->belongsTo(User::class); }
    public function notifiable() { return $this->morphTo(); }

    public function markRead(): void
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }
}