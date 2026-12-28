<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateHmacKeys extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'key:generate-hmac {--force : Replace keys that already have a value}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate values for the custom keys in .env';

    /**
     * Execute the console command.
     */

    // Put your own .env key names here
    protected array $keys = [
        'LUCAS_KEYS'
    ];

    public function handle()
    {
        $path = base_path('.env');

        if (! file_exists($path)) {
            $this->error('.env file not found.');

            return self::FAILURE;
        }

        $env = file_get_contents($path);

        $today = Carbon::now('Asia/Manila')->format('Ymd');

        foreach ($this->keys as $key) {
            $line = $key . "=v$today:" . bin2hex(random_bytes(32));
            $pattern = '/^' . preg_quote($key, '/') . '=([^\r\n]*)/m';

            if (! preg_match($pattern, $env, $match)) {
                $env = rtrim($env) . PHP_EOL . $line . PHP_EOL;
            } elseif (trim($match[1], " \t\"'") === '' || $this->option('force')) {
                $env = preg_replace($pattern, $line, $env);
            } else {
                $this->warn("{$key} already has a value. Skipped.");
                continue;
            }

            $this->info("{$key} generated.");
        }

        if (file_put_contents($path, $env) === false) {
            $this->error('Could not write to .env.');

            return self::FAILURE;
        }
    }
}
