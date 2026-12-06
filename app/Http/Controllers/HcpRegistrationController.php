<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHcpRegistrationRequest;
use App\Models\HcpRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HcpRegistrationController extends Controller
{
    /**
     * Show the HCP registration form.
     */
    public function create(): Response
    {
        return Inertia::render('Registration/Create');
    }

    /**
     * Store a new HCP registration.
     */
    public function store(StoreHcpRegistrationRequest $request): RedirectResponse
    {
        HcpRegistration::create([
            ...$request->safe()->except('confirmation'),
            'confirmed_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()
            ->route('registration.success')
            ->with('registered', true);
    }

    /**
     * Show the confirmation screen after a successful registration.
     */
    public function success(Request $request): Response|RedirectResponse
    {
        if (! $request->session()->get('registered')) {
            return redirect()->route('home');
        }

        return Inertia::render('Registration/Success');
    }
}
