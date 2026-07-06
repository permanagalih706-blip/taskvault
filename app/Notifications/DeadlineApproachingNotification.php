<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DeadlineApproachingNotification extends Notification
{
    use Queueable;

    public $task;
    public $type; // 'weekly', 'daily', 'hourly'
    public $timeLabel; // e.g. "tersisa 7 hari", "tersisa 1 hari", "tersisa 5 jam"

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task, string $type, string $timeLabel)
    {
        $this->task = $task;
        $this->type = $type;
        $this->timeLabel = $timeLabel;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_number' => $this->task->task_number,
            'title' => $this->task->title,
            'priority' => $this->task->priority,
            'type' => $this->type,
            'time_label' => $this->timeLabel,
            'message' => 'Tenggat waktu tugas ' . $this->task->task_number . ' (' . $this->task->title . ') ' . $this->timeLabel . '!',
        ];
    }
}
