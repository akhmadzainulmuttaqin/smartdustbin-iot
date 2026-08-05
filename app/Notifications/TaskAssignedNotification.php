<?php

namespace App\Notifications;

use App\Models\Task;
use App\Notifications\Channels\TelegramChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Task $task;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        if ($notifiable->telegram_chat_id) {
            $channels[] = TelegramChannel::class;
        }

        return $channels;
    }

    /**
     * Get the Telegram representation of the notification.
     */
    public function toTelegram(object $notifiable): string
    {
        $device = $this->task->device;
        $taskLocation = $this->task->location ?: ($device->location ?? "N/A");
        $floor = $device->floor ?? null;
        $buildingDesc = null;

        if ($device) {
            $building = \App\Models\Building::where('name', $device->location)
                ->where('floor', $device->floor)
                ->first();
            if ($building) {
                $buildingDesc = $building->description;
            }
        } else if ($this->task->location) {
            $locationParts = explode('-', $this->task->location);
            $buildingName = trim($locationParts[0]);
            $buildingFloor = isset($locationParts[1]) ? trim($locationParts[1]) : null;

            $query = \App\Models\Building::where('name', $buildingName);
            if ($buildingFloor) {
                $query->where('floor', $buildingFloor);
            }
            $building = $query->first();
            if ($building) {
                $buildingDesc = $building->description;
                if (!$floor && $building->floor) {
                    $floor = $building->floor;
                }
            }
        }

        $staffName = $this->task->assignee->name ?? $notifiable->name ?? 'Unassigned';

        $locationText = "\n📍 *Location:* {$taskLocation}";
        if ($floor) {
            $locationText .= "\n🏢 *Floor:* {$floor}";
        }
        if ($buildingDesc) {
            $locationText .= "\nℹ️ *Location Details:* {$buildingDesc}";
        }

        $scheduled = $this->task->scheduled_at ? "\n⏰ *Scheduled:* {$this->task->scheduled_at->format('d/m/Y H:i')}" : "";

        return "📋 *New Task Assigned*\n\n" .
               "🔔 *Title:* {$this->task->title}\n" .
               "📝 *Description:* " . ($this->task->description ?? 'No description') . "\n" .
               "👤 *Assigned Staff:* {$staffName}" .
               $locationText .
               $scheduled . "\n\n" .
               "Please check your dashboard for more details.";
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $device = $this->task->device;
        $taskLocation = $this->task->location ?: ($device->location ?? "N/A");
        $floor = $device->floor ?? null;
        $buildingDesc = null;

        if ($device) {
            $building = \App\Models\Building::where('name', $device->location)
                ->where('floor', $device->floor)
                ->first();
            if ($building) {
                $buildingDesc = $building->description;
            }
        } else if ($this->task->location) {
            $locationParts = explode('-', $this->task->location);
            $buildingName = trim($locationParts[0]);
            $buildingFloor = isset($locationParts[1]) ? trim($locationParts[1]) : null;

            $query = \App\Models\Building::where('name', $buildingName);
            if ($buildingFloor) {
                $query->where('floor', $buildingFloor);
            }
            $building = $query->first();
            if ($building) {
                $buildingDesc = $building->description;
                if (!$floor && $building->floor) {
                    $floor = $building->floor;
                }
            }
        }

        $staffName = $this->task->assignee->name ?? $notifiable->name ?? 'Unassigned';

        $mail = (new MailMessage)
            ->subject('Task Assigned - Smart Dustbin')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new task has been assigned to you.')
            ->line('**Task Title:** ' . $this->task->title)
            ->line('**Description:** ' . ($this->task->description ?? 'No description provided'))
            ->line('**Assigned Staff:** ' . $staffName)
            ->line('**Location:** ' . $taskLocation);

        if ($floor) {
            $mail->line('**Floor:** ' . $floor);
        }
        if ($buildingDesc) {
            $mail->line('**Location Details:** ' . $buildingDesc);
        }

        return $mail
            ->when($this->task->device, function ($message) {
                return $message->line('**Target Device:** ' . $this->task->device->name);
            })
            ->when($this->task->scheduled_at, function ($message) {
                return $message->line('**Scheduled At:** ' . $this->task->scheduled_at->format('F j, Y H:i'));
            })
            ->line('Please log in to the Smart Dustbin system to view and update the task status.')
            ->action('View Task', url('/staff/dashboard'))
            ->line('Thank you for using Smart Dustbin!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'assigned_to' => $notifiable->id,
        ];
    }
}
