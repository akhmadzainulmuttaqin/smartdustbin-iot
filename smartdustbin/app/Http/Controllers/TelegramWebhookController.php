<?php

namespace App\Http\Controllers;

use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    protected $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    /**
     * Handle incoming Telegram webhook updates
     */
    public function handle(Request $request)
    {
        $update = $request->all();

        // Check if there is a message
        if (!isset($update['message'])) {
            return response()->json(['status' => 'no_message']);
        }

        $message = $update['message'];
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';
        $firstName = $message['from']['first_name'] ?? 'User';
        $username = $message['from']['username'] ?? 'N/A';

        // Handle /start command
        if (str_starts_with($text, '/start')) {
            $reply = "👋 *Hello, {$firstName}!* \n\n" .
                     "Your Telegram information is:\n" .
                     "🆔 *Id:* `{$chatId}`\n" .
                     "👤 *First Name:* {$firstName}\n" .
                     "👤 *Username:* @{$username}\n\n" .
                     "Please copy your *Id* and paste it into your profile settings in the Smart Dustbin system to receive notifications.";
            
            $this->telegram->sendMessage($chatId, $reply);
        }

        return response()->json(['status' => 'ok']);
    }
}
