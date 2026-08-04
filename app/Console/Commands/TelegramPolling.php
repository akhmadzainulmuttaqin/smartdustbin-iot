<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TelegramPolling extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:telegram-poll';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Poll Telegram for updates (Local Testing Only)';

    /**
     * Execute the console command.
     */
    public function handle(\App\Services\TelegramService $telegram)
    {
        $this->info('Checking for active Webhooks...');
        $baseUrl = "https://api.telegram.org/bot" . config('services.telegram.bot_token');
        
        // Delete any active webhook first
        try {
            $response = \Illuminate\Support\Facades\Http::get("{$baseUrl}/deleteWebhook");
            if ($response->successful()) {
                $this->info('Webhook deleted successfully. Ready for polling.');
            }
        } catch (\Exception $e) {
            $this->warn('Could not delete webhook, but proceeding anyway...');
        }

        $this->info('Starting Telegram Polling... (Press Ctrl+C to stop)');
        
        $offset = 0;
        $baseUrl = "https://api.telegram.org/bot" . config('services.telegram.bot_token');

        while (true) {
            try {
                $response = \Illuminate\Support\Facades\Http::get("{$baseUrl}/getUpdates", [
                    'offset' => $offset,
                    'timeout' => 30,
                ]);

                if ($response->successful()) {
                    $updates = $response->json('result');

                    foreach ($updates as $update) {
                        $offset = $update['update_id'] + 1;

                        if (isset($update['message'])) {
                            $message = $update['message'];
                            $chatId = $message['chat']['id'];
                            $text = $message['text'] ?? '';
                            $firstName = $message['from']['first_name'] ?? 'User';
                            $username = $message['from']['username'] ?? 'N/A';

                            $this->info("Received message: $text from $firstName");

                            if (str_starts_with($text, '/start')) {
                                $reply = "👋 *Hello, {$firstName}!* \n\n" .
                                         "Your Telegram information is:\n" .
                                         "🆔 *Id:* `{$chatId}`\n" .
                                         "👤 *First Name:* {$firstName}\n" .
                                         "👤 *Username:* @{$username}\n\n" .
                                         "Please copy your *Id* and paste it into your profile settings.";
                                
                                $telegram->sendMessage($chatId, $reply);
                                $this->info("Sent reply to $chatId");
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->error('Error: ' . $e->getMessage());
            }

            sleep(1);
        }
    }
}
