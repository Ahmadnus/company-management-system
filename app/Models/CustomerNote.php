<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerNote extends Model
{
    use SoftDeletes;
    protected $fillable = ['customer_id', 'user_id', 'title', 'body', 'is_private'];
    protected $casts    = ['is_private' => 'boolean'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function user()     { return $this->belongsTo(User::class); }
}