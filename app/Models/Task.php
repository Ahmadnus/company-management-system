<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'description', 'created_by', 'status', 'priority',
        'start_date', 'due_date', 'completed_at', 'progress',
        'customer_id', 'manager_approved', 'manager_feedback',
    ];

    protected $casts = [
        'start_date'       => 'date',
        'due_date'         => 'date',
        'completed_at'     => 'date',
        'manager_approved' => 'boolean',
    ];

    // ─── Status / Priority constants ─────────────────────────────────────────
    const STATUSES = [
        'new'          => 'New',
        'in_progress'  => 'In Progress',
        'under_review' => 'Under Review',
        'completed'    => 'Completed',
        'late'         => 'Late',
        'cancelled'    => 'Cancelled',
    ];

    const PRIORITIES = [
        'low'    => 'Low',
        'medium' => 'Medium',
        'high'   => 'High',
        'urgent' => 'Urgent',
    ];

    const STATUS_COLORS = [
        'new'          => 'blue',
        'in_progress'  => 'amber',
        'under_review' => 'purple',
        'completed'    => 'green',
        'late'         => 'red',
        'cancelled'    => 'gray',
    ];

    const PRIORITY_COLORS = [
        'low'    => 'gray',
        'medium' => 'blue',
        'high'   => 'orange',
        'urgent' => 'red',
    ];

      const STATUSES_AR = [
        'new'          => 'جديدة',
        'in_progress'  => 'قيد التنفيذ',
        'under_review' => 'قيد المراجعة',
        'completed'    => 'مكتملة',
        'late'         => 'متأخرة',
        'cancelled'    => 'ملغاة',
    ];
    const PRIORITIES_AR = [
        'low'    => 'منخفضة',
        'medium' => 'متوسطة',
        'high'   => 'عالية',
        'urgent' => 'عاجلة',
    ];
    
    
    // ─── Relationships ────────────────────────────────────────────────────────
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignees()
    {
     return $this->belongsToMany(User::class, 'task_assignments')
    ->withPivot(['assigned_by'])
    ->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class)->orderBy('created_at', 'asc');
    }

    public function statusHistory()
    {
        return $this->hasMany(TaskStatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────
    public function scopeForEmployee($query, int $userId)
    {
        return $query->whereHas('assignees', fn($q) => $q->where('users.id', $userId));
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled'])
                     ->whereDate('due_date', '<', now());
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    // ─── Accessors ────────────────────────────────────────────────────────────
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getPriorityLabelAttribute(): string
    {
        return self::PRIORITIES[$this->priority] ?? ucfirst($this->priority);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    public function getPriorityColorAttribute(): string
    {
        return self::PRIORITY_COLORS[$this->priority] ?? 'gray';
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date
            && $this->due_date->isPast()
            && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->due_date) return null;
        return now()->diffInDays($this->due_date, false);
    }
}