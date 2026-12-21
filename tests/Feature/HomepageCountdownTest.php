<?php

use App\Models\WebDetail;
use App\Models\WebSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage passes the first setting detail countdown to javascript', function () {
    $setting = WebSetting::create(['site_name' => 'First setting']);
    WebDetail::create([
        'web_setting_id' => $setting->id,
        'date_countdown' => '2027-09-22 08:15:00',
    ]);

    $otherSetting = WebSetting::create(['site_name' => 'Other setting']);
    WebDetail::create([
        'web_setting_id' => $otherSetting->id,
        'date_countdown' => '2028-01-01 00:00:00',
    ]);

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('data-countdown-date="2027-09-22T08:15:00+00:00"', false)
        ->assertDontSee('Countdown date is not available.');
});

test('homepage shows when the countdown date is unavailable', function (string $state) {
    if ($state !== 'no setting') {
        $setting = WebSetting::create(['site_name' => 'Setting']);

        if ($state === 'no date') {
            WebDetail::create(['web_setting_id' => $setting->id]);
        }
    }

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('id="footer-contact"', false)
        ->assertSee('Countdown date is not available.')
        ->assertDontSee('data-countdown-date=', false);
})->with(['no setting', 'no detail', 'no date']);

test('footer still displays all details when a setting exists', function () {
    $setting = WebSetting::create(['site_name' => 'Setting']);
    WebDetail::create(['web_setting_id' => $setting->id, 'event_theme' => 'First theme']);
    WebDetail::create(['web_setting_id' => $setting->id, 'event_theme' => 'Second theme']);

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('Theme: First theme')
        ->assertSee('Theme: Second theme');
});
