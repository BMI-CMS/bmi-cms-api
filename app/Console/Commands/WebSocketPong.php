<?php

namespace App\Console\Commands;

use App\Events\Pong;
use Illuminate\Console\Command;

class WebSocketPong extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'websocket:pong {--interval= : Seconds between pongs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Broadcast a pong to all listeners at a fixed interval';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $interval = max(1, (int) ($this->option('interval') ?? config('websocket.pong_interval')));

        while(true) {
            rescue(fn () => Pong::dispatch());
            sleep(($interval));
        }
    }
}
