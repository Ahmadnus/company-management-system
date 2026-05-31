<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'industry', 'address',
        'city', 'country', 'status', 'source', 'value', 'avatar',
        'assigned_to', 'created_by',
    ];

    protected $casts = ['value' => 'decimal:2'];

    const STATUSES = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
        'prospect' => 'Prospect',
        'churned'  => 'Churned',
    ];

    // ── Relationships ─────────────────────────────────────────────

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notes()
    {
        return $this->hasMany(CustomerNote::class)->orderBy('created_at', 'desc');
    }

    public function attachments()
    {
        return $this->hasMany(CustomerAttachment::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // ── Services ──────────────────────────────────────────────────

    public function customerServices()
    {
        return $this->hasMany(CustomerService::class)->orderByDesc('created_at');
    }

    public function activeServices()
    {
        return $this->hasMany(CustomerService::class)->where('status', 'active');
    }

    public function subscriptions()
    {
        return $this->hasMany(\App\Models\CustomerSubscription::class)->orderByDesc('created_at');
    }

    public function activeSubscriptions()
    {
        return $this->hasMany(\App\Models\CustomerSubscription::class)->where('status', 'active');
    }

    // ── Scopes ────────────────────────────────────────────────────

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name',    'like', "%{$term}%")
              ->orWhere('email',   'like', "%{$term}%")
              ->orWhere('company', 'like', "%{$term}%")
              ->orWhere('phone',   'like', "%{$term}%");
        });
    }

    // ── Accessors ─────────────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) return asset('storage/customers/' . $this->avatar);
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0ea5e9&color=fff&size=128';
    }
}
