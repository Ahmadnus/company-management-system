<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class CustomerService extends Model
{
    use HasFactory;

    protected $table = 'customer_services';

    protected $fillable = [
        'customer_id', 'service_id', 'created_by',
        'start_date', 'end_date', 'status',
        'price', 'notes', 'auto_renew', 'notified_at',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'price'        => 'decimal:2',
        'auto_renew'   => 'boolean',
        'notified_at'  => 'datetime',
    ];

    const STATUSES = [
        'active'    => 'نشط',
        'expired'   => 'منتهي',
        'cancelled' => 'ملغى',
        'pending'   => 'معلق',
    ];

    const STATUS_COLORS = [
        'active'    => 'green',
        'expired'   => 'red',
        'cancelled' => 'gray',
        'pending'   => 'amber',
    ];

    // ── العلاقات ──────────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ───────────────────────────────────────────────────

    /** اشتراكات نشطة */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /** تنتهي خلال $days يوم */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
                     ->whereNotNull('end_date')
                     ->whereDate('end_date', '<=', now()->addDays($days))
                     ->whereDate('end_date', '>=', now());
    }

    /** منتهية الصلاحية ولم تُحدَّث */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'active')
                     ->whereNotNull('end_date')
                     ->whereDate('end_date', '<', now());
    }

    // ── Accessors ────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    /** هل تنتهي خلال 30 يوم؟ */
    public function getIsExpiringSoonAttribute(): bool
    {
        if (! $this->end_date || $this->status !== 'active') return false;
        return $this->end_date->diffInDays(now()) <= 30 && $this->end_date->isFuture();
    }

    /** هل انتهت؟ */
    public function getIsExpiredAttribute(): bool
    {
        return $this->end_date && $this->end_date->isPast() && $this->status === 'active';
    }

    /** كم يوم تبقى */
    public function getDaysRemainingAttribute(): int
    {
        if (! $this->end_date) return 9999;
        return max(0, (int) now()->diffInDays($this->end_date, false));
    }
}
