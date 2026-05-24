<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskStatusHistory extends Model
{
    protected $fillable = ['task_id', 'changed_by', 'old_status', 'new_status', 'note'];

    public function task()      { return $this->belongsTo(Task::class); }
    public function changedBy() { return $this->belongsTo(User::class, 'changed_by'); }
}