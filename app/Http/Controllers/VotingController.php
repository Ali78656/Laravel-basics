<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VotingController extends Controller
{
    /**
     * Show voting form.
     */
    public function create(): View
    {
        return view('voting.create');
    }

    /**
     * Handle vote submission 
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'cnic' => ['required', 'string', 'regex:/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/'],
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already used for voting.',
            'cnic.required' => 'CNIC is required.',
            'cnic.regex' => 'CNIC must be in format 33303-1234567-6',
        ]);

        DB::table('users')->insert([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'cnic' => $request->cnic,
        ]);

        return redirect()
            ->route('voting.create')
            ->with('success', 'Your vote details have been submitted successfully.');
    }
}
