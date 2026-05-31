<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'default_price',
        'billing_cycle', 'icon', 'is_active', 'created_by',
    ];

    protected $casts = [
        'default_price' => 'decimal:2',
        'is_active'     => 'boolean',
    ];

    const BILLING_CYCLES = [
        'monthly'   => 'شهري',
        'quarterly' => 'ربع سنوي',
        'yearly'    => 'سنوي',
        'one_time'  => 'دفعة واحدة',
    ];

    // ── العلاقات ──────────────────────────────────────────────────

    public function customerServices()
    {
        return $this->hasMany(CustomerService::class);
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_services')
                    ->withPivot(['start_date','end_date','status','price','notes','auto_renew'])
                    ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ───────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Accessors ────────────────────────────────────────────────

    public function getBillingCycleLabelAttribute(): string
    {
        return self::BILLING_CYCLES[$this->billing_cycle] ?? $this->billing_cycle;
    }
}
