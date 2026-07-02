<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('demo:seed', function () {
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'test@example.com'],
        ['name' => 'Test User', 'password' => bcrypt('password123')],
    );

    $link = \App\Models\Link::create([
        'user_id' => $user->id,
        'original_url' => 'https://laravel.com/docs',
    ]);

    $this->info('USER_ID=' . $user->id);
    $this->info('SHORT_CODE=' . $link->short_code);
    $this->info('SHORT_URL=' . $link->short_url);
})->purpose('Seed a demo user and link');

Artisan::command('demo:stats', function () {
    foreach (\App\Models\Link::withCount('clicks')->get() as $link) {
        $this->info($link->short_code . ' -> ' . $link->original_url . ' | clicks: ' . $link->clicks_count);
        foreach ($link->clicks()->latest()->get() as $click) {
            $this->line('   ' . $click->created_at . '  ip=' . $click->ip_address);
        }
    }
})->purpose('Show link click stats');
