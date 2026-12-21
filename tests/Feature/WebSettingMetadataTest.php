<?php

use App\Models\WebSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('pages render metadata and favicon from web settings', function (string $route) {
    WebSetting::create([
        'site_name' => 'Event',
        'site_description' => 'Congress & "urology" updates',
        'site_keywords' => ['urology', 'Bali & medicine'],
        'site_favicon' => 'websettings/event.ico',
    ]);

    $this->get(route($route))
        ->assertOk()
        ->assertSee('<meta name="description" content="Congress &amp; &quot;urology&quot; updates" />', false)
        ->assertSee('<meta name="keywords" content="urology, Bali &amp; medicine" />', false)
        ->assertSee('href="'.Storage::disk('public')->url('websettings/event.ico').'"', false);
})->with(['homepage', 'faculties']);

test('pages render safely without web settings or optional metadata', function (bool $hasSetting) {
    if ($hasSetting) {
        WebSetting::create(['site_name' => 'Event']);
    }

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('<meta name="description" content="" />', false)
        ->assertSee('<meta name="keywords" content="" />', false)
        ->assertSee('href="'.asset('assets/images/favicon.ico').'"', false);
})->with([false, true]);
