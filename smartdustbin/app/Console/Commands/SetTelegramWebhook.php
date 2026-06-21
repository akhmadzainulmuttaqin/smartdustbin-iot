<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:set-webhook {url}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the Telegram bot webhook URL';

    /**
     * Execute the console command.
     */
    public function handle(\App\Services\TelegramService $telegram)
    {
        $url = $this->argument('url');
        
        // Ensure the URL ends with /api/telegram/webhook
        if (!str_ends_with($url, '/api/telegram/webhook')) {
            $url = rtrim($url, '/') . '/api/telegram/webhook';
        }

        $this->info("Setting webhook to: $url");

        if ($telegram->setWebhook($url)) {
            $this->info('Webhook set successfully!');
        } else {
            $this->error('Failed to set webhook.');
        }
    }
}
