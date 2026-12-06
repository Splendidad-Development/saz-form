<?php

use App\Models\HcpRegistration;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return array<string, string>
 */
function validRegistrationData(array $overrides = []): array
{
    return [
        'first_name' => 'Sara',
        'last_name' => 'Al-Qahtani',
        'hospital' => 'King Faisal Specialist Hospital',
        'scfhs_number' => '12-RM-345678',
        'phone_number' => '+966 50 123 4567',
        'email' => 'Sara@Example.com',
        'confirmation' => '1',
        ...$overrides,
    ];
}

test('the registration form is shown on the home page', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Registration/Create'));
});

test('a healthcare professional can register', function () {
    $this->post(route('registration.store'), validRegistrationData())
        ->assertRedirect(route('registration.success'))
        ->assertSessionHas('registered', true);

    $registration = HcpRegistration::sole();

    expect($registration)
        ->first_name->toBe('Sara')
        ->last_name->toBe('Al-Qahtani')
        ->hospital->toBe('King Faisal Specialist Hospital')
        ->scfhs_number->toBe('12-RM-345678')
        ->phone_number->toBe('+966 50 123 4567')
        ->email->toBe('sara@example.com')
        ->confirmed_at->not->toBeNull();
});

test('the success screen is shown after registering', function () {
    $this->withSession(['registered' => true])
        ->get(route('registration.success'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Registration/Success'));
});

test('the success screen redirects home without a registration', function () {
    $this->get(route('registration.success'))
        ->assertRedirect(route('home'));
});

test('registration requires every field', function () {
    $this->post(route('registration.store'), [])
        ->assertSessionHasErrors([
            'first_name',
            'last_name',
            'hospital',
            'scfhs_number',
            'phone_number',
            'email',
            'confirmation',
        ]);

    expect(HcpRegistration::count())->toBe(0);
});

test('registration rejects invalid values', function (string $field, string $value) {
    $this->post(route('registration.store'), validRegistrationData([$field => $value]))
        ->assertSessionHasErrors($field);

    expect(HcpRegistration::count())->toBe(0);
})->with([
    'invalid email' => ['email', 'not-an-email'],
    'invalid phone' => ['phone_number', 'call me maybe'],
    'invalid scfhs number' => ['scfhs_number', '12 34; drop'],
    'unconfirmed hcp' => ['confirmation', '0'],
]);
