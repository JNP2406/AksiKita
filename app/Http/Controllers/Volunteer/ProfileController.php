<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->volunteerProfile;

        abort_if(!$profile, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'status' => ['nullable', Rule::in([
                'student', 'employed', 'other'
            ])],
            'institution' => ['nullable', 'string', 'max:255'],
            'profile_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $oldPhoto = $profile->profile_photo;
        $newPhoto = null;

        if ($request->hasFile('profile_photo')) {
            $newPhoto = $request->file('profile_photo')
                ->store('volunteer-profiles', 'public');
        }

        try {
            DB::transaction(function () use (
                $user, $profile, $validated, $newPhoto
            ) {
                $user->update([
                    'name' => $validated['name'],
                ]);

                $profile->update([
                    'date_of_birth' => $validated['date_of_birth'] ?? null,
                    'status' => $validated['status'] ?? null,
                    'institution' => $validated['institution'] ?? null,
                    'profile_photo' => $newPhoto
                        ?? $profile->profile_photo,
                ]);
            });
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('volunteer.dashboard')
            ->with('success', __('volunteer.profile_updated_success'));
    }
}