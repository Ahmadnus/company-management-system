<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NotificationService
{
    public static function send(
        User $recipient,
        string $type,
        string $title,
        string $body = '',
        string $link = '',
        ?Model $notifiable = null
    ): void {
        Notification::create([
            'user_id'         => $recipient->id,
            'type'            => $type,
            'title'           => $title,
            'body'            => $body,
            'link'            => $link,
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
            'notifiable_id'   => $notifiable?->id,
            'is_read'         => false,
            'read_at'         => null,
        ]);
    }

    public static function taskAssigned(User $employee, Task $task): void
    {
        self::send(
            $employee,
            'task_assigned',
            'New Task Assigned',
            "You have been assigned to: {$task->title}",
            route('employee.tasks.show', $task->id),
            $task
        );
    }

    public static function taskUpdated(User $manager, Task $task, string $newStatus): void
    {
        $statusLabel = Task::STATUSES[$newStatus] ?? $newStatus;
        $assigneeName = $task->assignees->first()?->name ?? 'An employee';

        self::send(
            $manager,
            'task_updated',
            'Task Status Updated',
            "{$assigneeName} updated \"{$task->title}\" to {$statusLabel}.",
            route('manager.tasks.show', $task->id),
            $task
        );
    }

    public static function messageSent(User $recipient, User $sender): void
    {
        self::send(
            $recipient,
            'message_received',
            'New Message',
            "You have a new message from {$sender->name}",
            route('messages.show', $sender->id)
        );
    }

    public static function taskApproved(User $employee, Task $task, bool $approved): void
    {
        self::send(
            $employee,
            $approved ? 'task_approved' : 'task_rejected',
            $approved ? 'Task Approved' : 'Task Rejected',
            $approved
                ? "Your work on \"{$task->title}\" has been approved!"
                : "Manager has feedback on \"{$task->title}\".",
            route('employee.tasks.show', $task->id),
            $task
        );
    }
}