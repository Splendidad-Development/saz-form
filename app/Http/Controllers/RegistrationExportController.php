<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Http\Requests\UnlockExportRequest;
use App\Models\HcpRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
     * Download every registration as a CSV file.
     */
    public function download(): StreamedResponse
    {
        $fileName = 'hcp-registrations-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                throw new RuntimeException('Unable to open the export output stream.');
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'First name',
                'Last name',
                'Hospital',
                'SCFHS number',
                'Phone number',
                'Email address',
                'Confirmed HCP at',
                'Registered at',
            ], escape: '');

            HcpRegistration::query()
                ->orderBy('id')
                ->lazyById(500)
                ->each(function (HcpRegistration $registration) use ($handle): void {
                    fputcsv($handle, [
                        $registration->id,
                        self::sanitizeCell($registration->first_name),
                        self::sanitizeCell($registration->last_name),
                        self::sanitizeCell($registration->hospital),
                        self::sanitizeCell($registration->scfhs_number),
                        $registration->phone_number,
                        self::sanitizeCell($registration->email),
                        $registration->confirmed_at->format('Y-m-d H:i:s'),
                        $registration->created_at?->format('Y-m-d H:i:s'),
                    ], escape: '');
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Prevent spreadsheet formula injection by prefixing risky free-text values.
     */
    private static function sanitizeCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
