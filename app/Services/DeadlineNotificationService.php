<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Notifications\DeadlineApproachingNotification;
use Carbon\Carbon;

class DeadlineNotificationService
{
    /**
     * Scan tasks and generate appropriate notifications for the given user.
     */
    public static function checkAndGenerate(User $user): void
    {
        $now = Carbon::now();

        // 1. Dapatkan task aktif yang relevan dengan user saat ini
        if ($user->hasRole('Admin')) {
            $tasks = Task::where('status', '!=', 'Completed')->get();
        } elseif ($user->hasRole('Client')) {
            $tasks = Task::where('client_id', $user->id)->where('status', '!=', 'Completed')->get();
        } elseif ($user->hasRole('Worker')) {
            $tasks = Task::where('worker_id', $user->id)->where('status', '!=', 'Completed')->get();
        } else {
            return;
        }

        foreach ($tasks ?? [] as $task) {
            $deadline = Carbon::parse($task->deadline)->endOfDay();
            $hoursLeft = $now->diffInHours($deadline, false);

            // Jika tenggat waktu sudah terlewati, lewati
            if ($hoursLeft < 0) {
                continue;
            }

            // A. Notifikasi Mingguan (Tersisa seminggu: di bawah 168 jam hingga 24 jam)
            if ($hoursLeft <= 168 && $hoursLeft > 24) {
                $alreadyNotified = $user->notifications()
                    ->where('data->task_id', $task->id)
                    ->where('data->type', 'weekly')
                    ->exists();

                if (!$alreadyNotified) {
                    $user->notify(new DeadlineApproachingNotification($task, 'weekly', 'tersisa 1 minggu'));
                }
            }

            // B. Notifikasi Harian (Tersisa sehari: di bawah 24 jam hingga 12 jam)
            elseif ($hoursLeft <= 24 && $hoursLeft > 12) {
                $alreadyNotified = $user->notifications()
                    ->where('data->task_id', $task->id)
                    ->where('data->type', 'daily')
                    ->exists();

                if (!$alreadyNotified) {
                    $user->notify(new DeadlineApproachingNotification($task, 'daily', 'tersisa 1 hari'));
                }
            }

            // C. Notifikasi Berkala Jam (Di bawah 12 jam)
            elseif ($hoursLeft <= 12) {
                // Tentukan frekuensi notifikasi (interval jam) berdasarkan prioritas
                switch ($task->priority) {
                    case 'Urgent':
                        $intervalHours = 1; // Tiap jam
                        break;
                    case 'High':
                        $intervalHours = 3; // Tiap 3 jam
                        break;
                    case 'Medium':
                        $intervalHours = 6; // Tiap 6 jam
                        break;
                    case 'Low':
                    default:
                        $intervalHours = 12; // Tiap 12 jam (hanya sekali)
                        break;
                }

                $lastNotification = $user->notifications()
                    ->where('data->task_id', $task->id)
                    ->where('data->type', 'hourly')
                    ->latest()
                    ->first();

                $shouldNotify = false;
                if (!$lastNotification) {
                    $shouldNotify = true;
                } else {
                    $hoursElapsed = $now->diffInHours($lastNotification->created_at);
                    if ($hoursElapsed >= $intervalHours) {
                        $shouldNotify = true;
                    }
                }

                if ($shouldNotify) {
                    $hoursRounded = ceil($hoursLeft);
                    $timeLabel = 'tersisa ' . ($hoursRounded > 0 ? $hoursRounded : 1) . ' jam';
                    $user->notify(new DeadlineApproachingNotification($task, 'hourly', $timeLabel));
                }
            }
        }
    }
}
