<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Meet;
use App\Models\User;
class MeetingNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:meeting-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now()->startOfMinute();
        $meetings = Meet::where('start_time', $now)->get();
        foreach ($meetings as $meeting) {
        $users = User::whereIn('id', $meeting->participants->get())->keyBy('id');

            foreach ($meeting->participants as $user) {
                Http::post(config('services.webhook.url'), [
                    'user_id' => $user->id,
                    'message' => 'Sayın ' . $user->name . ', ' . $meeting->start_time . '-' . $meeting->end_time . ' saatleri arasindaki' . ', toplantınız "' . $meeting->title . '" başlamak üzere. Lütfen hazırlıklarınızı yapınız. ',
                ]);
            }
        }

    }
}
