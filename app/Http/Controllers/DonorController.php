<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;

class DonorController extends Controller
{
    // Show donor registration page
    public function create()
    {
        $donor = auth()->user()->donor;

        if ($donor) {
            return redirect('/my-donor-profile')
                ->with('success', 'You already have a donor profile.');
        }

        return view('register-donor');
    }

    // Save donor registration
    public function store(Request $request)
    {
        // Prevent multiple donor profiles for one account
        if (auth()->user()->donor) {
            return redirect('/my-donor-profile')
                ->with('success', 'You already have a donor profile.');
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:donors,phone',
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'location' => 'required|string|max:255',
        ], [
            'phone.unique' => 'This phone number is already registered.',
        ]);

        // Connect donor profile to logged-in user
        $validated['user_id'] = auth()->id();

        Donor::create($validated);

        return redirect('/')
            ->with('success', 'Thank you for registering as a blood donor!');
    }

    // Show logged-in user's donor profile
    public function myProfile()
    {
        $donor = auth()->user()->donor;

        if (!$donor) {
            return redirect('/register-donor')
                ->with('error', 'You have not registered as a donor yet.');
        }

        return view('my-donor-profile', compact('donor'));
    }

    // Update donor profile
    public function updateProfile(Request $request)
    {
        $donor = auth()->user()->donor;

        if (!$donor) {
            return redirect('/register-donor')
                ->with('error', 'You have not registered as a donor yet.');
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:donors,phone,' . $donor->id,
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'location' => 'required|string|max:255',
            'is_available' => 'required|boolean',
        ], [
            'phone.unique' => 'This phone number is already registered.',
        ]);

        $donor->update($validated);

        return redirect('/my-donor-profile')
            ->with('success', 'Your donor profile has been updated successfully!');
    }

    // Search for available donors
    public function search(Request $request)
    {
        $validated = $request->validate([
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'location' => 'nullable|string|max:255',
        ]);

        if (empty($validated['blood_group']) && empty($validated['location'])) {
            return view('find-donor');
        }

        $query = Donor::where('is_available', true);

        if (!empty($validated['blood_group'])) {
            $query->where('blood_group', $validated['blood_group']);
        }

        if (!empty($validated['location'])) {
            $query->where('location', 'LIKE', '%' . $validated['location'] . '%');
        }

        $donors = $query->get();

        return view('find-donor', compact('donors', 'validated'));
    }
}
