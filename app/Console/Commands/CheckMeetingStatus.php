<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Meet;

class CheckMeetingStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-meeting-status';
    protected $description = 'Check the status of meetings and update accordingly';

    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();

        Meet::where('start_time', $now)->each(function ($meet) {
            $this->sendWebHook($meet, 'started');
        });

        Meet::where('end_time', $now)->each(function ($meet) {
            $this->sendWebHook($meet, 'ended');
        });
    }

    private function sendWebHook($meet, $event)
    {
        $webhookUrl = config('services.webhook.url');
        $payload = [
            'event' => $event,
            'meet_id' => $meet->id,
            'title' => $meet->title,
            'start_time' => $meet->start_time,
            'end_time' => $meet->end_time,
        ];

        Http::post($webhookUrl, $payload);
    }
}
