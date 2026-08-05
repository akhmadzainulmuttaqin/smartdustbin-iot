<?php

namespace App\Notifications;

use App\Models\Device;
use App\Notifications\Channels\TelegramChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DustbinFullNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $device;

    /**
     * Create a new notification instance.
     */
    public function __construct(Device $device)
    {
        $this->device = $device;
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
        $floor = $this->device->floor ?? null;
        $buildingDesc = null;

        if ($this->device->location) {
            $building = \App\Models\Building::where('name', $this->device->location)
                ->when($floor, function ($q) use ($floor) {
                    $q->where('floor', $floor);
                })
                ->first();
            if ($building) {
                $buildingDesc = $building->description;
                if (!$floor && $building->floor) {
                    $floor = $building->floor;
                }
            }
        }

        $locationText = "📍 *Location:* {$this->device->location}";
        if ($floor) {
            $locationText .= "\n🏢 *Floor:* {$floor}";
        }
        if ($buildingDesc) {
            $locationText .= "\nℹ️ *Location Details:* {$buildingDesc}";
        }

        return "⚠️ *Dustbin Full Alert*\n\n" .
               "The dustbin *{$this->device->name}* has reached *{$this->device->capacity}%* capacity.\n\n" .
               $locationText . "\n\n" .
               "Please clear it soon to avoid overflow.";
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $floor = $this->device->floor ?? null;
        $buildingDesc = null;

        if ($this->device->location) {
            $building = \App\Models\Building::where('name', $this->device->location)
                ->when($floor, function ($q) use ($floor) {
                    $q->where('floor', $floor);
                })
                ->first();
            if ($building) {
                $buildingDesc = $building->description;
                if (!$floor && $building->floor) {
                    $floor = $building->floor;
                }
            }
        }

        $mail = (new MailMessage)
            ->subject('⚠️ Dustbin Full Alert - Action Required')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('The dustbin **' . $this->device->name . '** has reached ' . $this->device->capacity . '% capacity.')
            ->line('Please arrange for immediate clearance to prevent overflow.')
            ->action('View Device Details', url('/staff/dashboard'))
            ->line('Device Status:')
            ->line('• Name: ' . $this->device->name)
            ->line('• Location: ' . $this->device->location);

        if ($floor) {
            $mail->line('• Floor: ' . $floor);
        }
        if ($buildingDesc) {
            $mail->line('• Location Details: ' . $buildingDesc);
        }

        return $mail
            ->line('• Capacity: ' . $this->device->capacity . '%')
            ->line('• Status: ' . ucfirst($this->device->status))
            ->line('Thank you for maintaining our waste management system.')
            ->salutation('Best regards, SmartDustbin System');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'device_id' => $this->device->id,
            'device_name' => $this->device->name,
            'location' => $this->device->location,
            'capacity' => $this->device->capacity,
        ];
    }
}
