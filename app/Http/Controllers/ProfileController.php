<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     * Shows a table of all user profiles.
     */
    public function index()
    {
        // Get all profiles from the database
        $profiles = Profile::all();
        // Return the index view and pass the profiles data to it
        return view('profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Return the create view, which contains the form to add a new profile
        return view('profiles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:500',
        ]);

        // Create a new profile linked to the logged-in user
        auth()->user()->profile()->create($validatedData);

        // Redirect the user back to the profiles index with a success message
        return redirect()->route('profiles.index')->with('success', 'Profile created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        // Return the show view and pass the specific profile data to it
        return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        // Make sure the authenticated user owns this profile before allowing editing
        if (auth()->id() !== $profile->user_id) {
            abort(403);
        }
        // Return the edit view with the profile data
        return view('profiles.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:500',
        ]);

        // Update the profile with the validated data
        $profile->update($validatedData);

        // Redirect with a success message
        return redirect()->route('profiles.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        // Delete the profile from the database
        $profile->delete();

        // Redirect with a success message
        return redirect()->route('profiles.index')->with('success', 'Profile deleted successfully.');
    }
}