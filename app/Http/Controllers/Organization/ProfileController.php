<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $organization = $user->organizationProfile;

        abort_if(!$organization, 403);

        if ($organization->is_suspended) {
            return back()->withErrors([
                'organization' => __('organization.profile_update_suspended_error'),
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $oldLogo = $organization->logo;
        $newLogo = null;

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')
                ->store('organization-logos', 'public');
        }

        try {
            DB::transaction(function () use (
                $user, $organization, $validated, $newLogo
            ) {
                $user->update([
                    'name' => $validated['name'],
                ]);

                $organization->update([
                    'organization_name' => $validated['organization_name'],
                    'description' => $validated['description'] ?? null,
                    'contact_phone' => $validated['contact_phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'logo' => $newLogo ?? $organization->logo,
                ]);
            });
        } catch (\Throwable $exception) {
            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }

            throw $exception;
        }

        if ($newLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.profile_updated_success'));
    }
}