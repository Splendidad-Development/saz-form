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

test('registrations can be downloaded as an excel file', function () {
    HcpRegistration::factory()->create([
        'first_name' => 'سارة',
        'last_name' => 'Al-Qahtani & Sons',
        'hospital' => '=HYPERLINK("evil")',
        'scfhs_number' => '0012345',
        'phone_number' => '+966501234567',
        'email' => 'sara@example.com',
    ]);
    HcpRegistration::factory()->create(['first_name' => 'Omar']);

    $response = $this->withSession([EnsureExportIsUnlocked::SessionKey => now()->addMinutes(10)->getTimestamp()])
        ->get(route('export.download'));

    $response->assertOk();
    expect($response->headers->get('Content-Type'))
        ->toBe('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
        ->and($response->headers->get('Content-Disposition'))
        ->toMatch('/attachment; filename=hcp-registrations-[\d-]+\.xlsx/');

    $zip = new ZipArchive;
    expect($zip->open($response->baseResponse->getFile()->getPathname()))->toBeTrue();

    $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
    $workbookXml = $zip->getFromName('xl/workbook.xml');
    $zip->close();

    $sheet = simplexml_load_string($sheetXml);
    $sheet->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

    $cellText = fn (string $reference): string => (string) ($sheet->xpath("//x:c[@r='{$reference}']//x:t")[0] ?? '');

    expect($workbookXml)->toContain('name="HCP registrations"')
        ->and($sheet->xpath('//x:row'))->toHaveCount(3)
        ->and($cellText('A1'))->toBe('ID')
        ->and($cellText('G1'))->toBe('Email address')
        ->and((string) $sheet->xpath("//x:c[@r='A2']/x:v")[0])->toBe('1')
        ->and($cellText('B2'))->toBe('سارة')
        ->and($cellText('C2'))->toBe('Al-Qahtani & Sons')
        ->and($cellText('D2'))->toBe('=HYPERLINK("evil")')
        ->and($cellText('E2'))->toBe('0012345')
        ->and($cellText('F2'))->toBe('+966501234567')
        ->and($cellText('B3'))->toBe('Omar')
        ->and($sheet->xpath('//x:f'))->toBeEmpty()
        ->and((string) $sheet->autoFilter['ref'])->toBe('A1:I3');
});

test('the export can be locked again', function () {
    $this->withSession([EnsureExportIsUnlocked::SessionKey => now()->addMinutes(10)->getTimestamp()])
        ->post(route('export.lock'))
        ->assertRedirect(route('export.show'))
        ->assertSessionMissing(EnsureExportIsUnlocked::SessionKey);
});
