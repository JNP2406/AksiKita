<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.index');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => __('auth_page.login_invalid_credentials'),
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        return match ($user->role) {
            'volunteer' => redirect()->route('volunteer.dashboard'),
            'organization' => redirect()->route('organization.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403),
        };
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:volunteer,organization'],

            'name' => [
                'required_if:role,volunteer',
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],

            'organization_name' => [
                'required_if:role,organization',
                'nullable',
                'string',
                'max:255',
            ],

            'document_type' => [
                'required_if:role,organization',
                'nullable',
                'in:sk,skt',
            ],

            'document_number' => [
                'required_if:role,organization',
                'nullable',
                'string',
                'max:255',
            ],

            'document' => [
                'required_if:role,organization',
                'nullable',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
        ]);

        $isOrganization = $validated['role'] === 'organization';

        $accountName = $isOrganization
            ? $validated['organization_name']
            : $validated['name'];

        $documentPath = null;

        if ($isOrganization) {
            $documentPath = $request
                ->file('document')
                ->store('organization-documents', 'local');
        }

        try {
            $user = DB::transaction(function () use (
                $validated,
                $accountName,
                $documentPath,
                $isOrganization
            ) {
                $user = User::create([
                    'name' => $accountName,
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => $validated['role'],
                ]);

                if (!$isOrganization) {
                    $user->volunteerProfile()->create();
                } else {
                    $user->organizationProfile()->create([
                        'organization_name' => $validated['organization_name'],
                        'document_type' => $validated['document_type'],
                        'document_number' => $validated['document_number'],
                        'document_path' => $documentPath,
                    ]);
                }

                return $user;
            });
        } catch (\Throwable $exception) {
            if ($documentPath !== null) {
                Storage::disk('local')->delete($documentPath);
            }

            throw $exception;
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $isOrganization
            ? redirect()->route('organization.dashboard')
            : redirect()->route('volunteer.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}