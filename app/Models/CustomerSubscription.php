<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerSubscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id', 'service_name', 'service_type', 'description',
        'start_date', 'end_date', 'duration_months', 'status',
        'price', 'auto_renew', 'renewal_date', 'notes', 'created_by',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'renewal_date' => 'date',
        'price'        => 'decimal:2',
        'auto_renew'   => 'boolean',
    ];

    // ── Constants ────────────────────────────────────────────────

    const STATUSES = [
        'active'    => 'نشط',
        'pending'   => 'معلق',
        'expired'   => 'منتهي',
        'cancelled' => 'ملغى',
    ];

    const STATUS_COLORS = [
        'active'    => 'green',
        'pending'   => 'amber',
        'expired'   => 'red',
        'cancelled' => 'gray',
    ];

    const SERVICE_TYPES = [
        'hosting'     => 'استضافة ويب',
        'domain'      => 'نطاق دومين',
        'maintenance' => 'صيانة',
        'ssl'         => 'شهادة SSL',
        'email'       => 'بريد إلكتروني',
        'design'      => 'تصميم',
        'development' => 'تطوير',
        'seo'         => 'SEO',
        'other'       => 'أخرى',
    ];

    // ── Relationships ─────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ───────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
                     ->whereNotNull('end_date')
                     ->whereDate('end_date', '>=', now())
                     ->whereDate('end_date', '<=', now()->addDays($days));
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'active')
                     ->whereNotNull('end_date')
                     ->whereDate('end_date', '<', now());
    }

    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('service_type', $type);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('service_name', 'like', "%{$term}%")
              ->orWhere('service_type', 'like', "%{$term}%")
              ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$term}%"));
        });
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

    public function getServiceTypeLabelAttribute(): string
    {
        return self::SERVICE_TYPES[$this->service_type] ?? ($this->service_type ?? '—');
    }

    public function getDaysRemainingAttribute(): int
    {
        if (! $this->end_date) return 9999;
        return max(0, (int) now()->diffInDays($this->end_date, false));
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (! $this->end_date || $this->status !== 'active') return false;
        return $this->end_date->isFuture() && $this->days_remaining <= 30;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'active'
            && $this->end_date
            && $this->end_date->isPast();
    }

    public function getProgressPercentAttribute(): int
    {
        if (! $this->end_date || ! $this->start_date) return 0;
        $total   = max($this->start_date->diffInDays($this->end_date), 1);
        $elapsed = $this->start_date->diffInDays(now());
        return min(100, (int) round($elapsed / $total * 100));
    }
}
