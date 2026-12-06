<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Http\Requests\UnlockExportRequest;
use App\Models\HcpRegistration;
use App\Support\XlsxWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationExportController extends Controller
{
    /**
     * Show the export page, or the password prompt when it is locked.
     */
    public function show(Request $request): Response
    {
        if (! EnsureExportIsUnlocked::isUnlocked($request)) {
            return Inertia::render('Export/Unlock');
        }

        return Inertia::render('Export/Index', [
            'totalRegistrations' => HcpRegistration::count(),
            'registrations' => HcpRegistration::query()
                ->latest('id')
                ->paginate(25)
                ->through(fn (HcpRegistration $registration): array => [
                    'id' => $registration->id,
                    'first_name' => $registration->first_name,
                    'last_name' => $registration->last_name,
                    'hospital' => $registration->hospital,
                    'scfhs_number' => $registration->scfhs_number,
                    'phone_number' => $registration->phone_number,
                    'email' => $registration->email,
                    'registered_at' => $registration->created_at?->format('Y-m-d H:i'),
                ]),
        ]);
    }

    /**
     * Unlock the export page when the correct password is given.
     *
     * @throws ValidationException
     */
    public function unlock(UnlockExportRequest $request): RedirectResponse
    {
        if (! $request->hasValidPassword()) {
            throw ValidationException::withMessages([
                'password' => 'The password is incorrect.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put(
            EnsureExportIsUnlocked::SessionKey,
            now()->addMinutes(config('registration.export_unlock_minutes'))->getTimestamp(),
        );

        return redirect()->route('export.show');
    }

    /**
     * Lock the export page again.
     */
    public function lock(Request $request): RedirectResponse
    {
        $request->session()->forget(EnsureExportIsUnlocked::SessionKey);

        return redirect()->route('export.show');
    }

    /**
     * Download every registration as an Excel (.xlsx) file.
     */
    public function download(XlsxWriter $xlsxWriter): BinaryFileResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'hcp-registrations-');

        if ($path === false) {
            throw new RuntimeException('Unable to create a temporary export file.');
        }

        $xlsxWriter->write(
            $path,
            'HCP registrations',
            [
                ['label' => 'ID', 'width' => 8],
                ['label' => 'First name', 'width' => 18],
                ['label' => 'Last name', 'width' => 18],
                ['label' => 'Hospital', 'width' => 36],
                ['label' => 'SCFHS number', 'width' => 18],
                ['label' => 'Phone number', 'width' => 20],
                ['label' => 'Email address', 'width' => 32],
                ['label' => 'Confirmed HCP at', 'width' => 20],
                ['label' => 'Registered at', 'width' => 20],
            ],
            HcpRegistration::query()
                ->lazyById(500)
                ->map(fn (HcpRegistration $registration): array => [
                    $registration->id,
                    $registration->first_name,
                    $registration->last_name,
                    $registration->hospital,
                    $registration->scfhs_number,
                    $registration->phone_number,
                    $registration->email,
                    $registration->confirmed_at->format('Y-m-d H:i:s'),
                    $registration->created_at?->format('Y-m-d H:i:s'),
                ]),
        );

        return response()
            ->download(
                $path,
                'hcp-registrations-'.now()->format('Y-m-d-His').'.xlsx',
                ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            )
            ->deleteFileAfterSend();
    }
}
