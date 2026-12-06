<?php

use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Models\HcpRegistration;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['registration.export_password' => 'secret-password']);
});

test('the export page asks for a password when locked', function () {
    $this->get(route('export.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Export/Unlock'));
});

test('a wrong password does not unlock the export', function () {
    $this->post(route('export.unlock'), ['password' => 'wrong'])
        ->assertSessionHasErrors('password')
        ->assertSessionMissing(EnsureExportIsUnlocked::SessionKey);
});

test('the export stays locked when no password is configured', function () {
    config(['registration.export_password' => null]);

    $this->post(route('export.unlock'), ['password' => ''])
        ->assertSessionHasErrors('password');

    $this->post(route('export.unlock'), ['password' => 'anything'])
        ->assertSessionHasErrors('password')
        ->assertSessionMissing(EnsureExportIsUnlocked::SessionKey);
});

test('the correct password unlocks the export page', function () {
    HcpRegistration::factory()->count(3)->create();

    $this->post(route('export.unlock'), ['password' => 'secret-password'])
        ->assertRedirect(route('export.show'))
        ->assertSessionHas(EnsureExportIsUnlocked::SessionKey);

    $this->get(route('export.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Export/Index')
            ->where('totalRegistrations', 3)
            ->has('registrations.data', 3)
        );
});

test('the export unlock expires', function () {
    $this->withSession([EnsureExportIsUnlocked::SessionKey => now()->subMinute()->getTimestamp()])
        ->get(route('export.show'))
        ->assertInertia(fn (Assert $page) => $page->component('Export/Unlock'));
});

test('the csv download requires an unlocked export', function () {
    $this->get(route('export.download'))
        ->assertRedirect(route('export.show'));
});

test('registrations can be downloaded as csv', function () {
    HcpRegistration::factory()->create([
        'first_name' => 'Sara',
        'last_name' => 'Al-Qahtani',
        'hospital' => '=HYPERLINK("evil")',
        'email' => 'sara@example.com',
        'phone_number' => '+966501234567',
    ]);

    $response = $this->withSession([EnsureExportIsUnlocked::SessionKey => now()->addMinutes(10)->getTimestamp()])
        ->get(route('export.download'));

    $response->assertOk()
        ->assertDownload();

    $csv = $response->streamedContent();

    expect($csv)
        ->toStartWith("\xEF\xBB\xBF")
        ->toContain('ID,"First name","Last name",Hospital')
        ->toContain('Sara,Al-Qahtani')
        ->toContain('sara@example.com')
        ->toContain(',+966501234567,')
        ->toContain('"\'=HYPERLINK(""evil"")"');
});

test('the export can be locked again', function () {
    $this->withSession([EnsureExportIsUnlocked::SessionKey => now()->addMinutes(10)->getTimestamp()])
        ->post(route('export.lock'))
        ->assertRedirect(route('export.show'))
        ->assertSessionMissing(EnsureExportIsUnlocked::SessionKey);
});
