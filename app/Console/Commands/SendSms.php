<?php

namespace App\Console\Commands;

use App\Services\SmsService;
use Illuminate\Console\Command;

class SendSms extends Command
{
    protected $signature = 'sms:send {mobile} {message}';
    protected $description = 'Send a generic SMS message';

    public function handle(SmsService $smsService): int
    {
        $mobile = $this->argument('mobile');
        $message = $this->argument('message');

        $result = $smsService->send($mobile, $message);

        if ($result['success']) {
            $this->info("SMS sent to {$mobile}");
            return self::SUCCESS;
        }

        $this->error("SMS failed: " . $result['message']);
        return self::FAILURE;
    }
}