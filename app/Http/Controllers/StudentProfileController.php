<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    /**
     * Show the student profile Form.
     */
    public function create(): View
    {
        return view('student_profile.create');
    }

      
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'size:11', 'regex:/^[0-9]{11}$/'],
            'cnic' => ['required', 'string', 'regex:/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/'],
            'pic' => ['required', 'file', 'image', 'mimes:jpeg,png', 'max:2048'],
        ], [
            'name.required' => 'Name is required.',
            'father_name.required' => 'Father name is required.',
            'mobile.required' => 'Mobile number is required.',
            'mobile.size' => 'Mobile number must be exactly 11 digits.',
            'mobile.regex' => 'Mobile number must contain only digits (11 digits).',
            'cnic.required' => 'CNIC is required.',
            'cnic.regex' => 'CNIC must be 13 digits with two dashes (e.g. 35201-1234567-1).',
            'pic.required' => 'Please upload a picture.',
            'pic.image' => 'File must be an image.',
            'pic.mimes' => 'Picture must be PNG or JPEG.',
            'pic.max' => 'Picture must not exceed 2MB.',
        ]);

        $file = $request->file('pic');
        $path = $file->store('student_pics', 'public');

        if (! $path || ! Storage::disk('public')->exists($path)) {
            return redirect()->back()->withInput()->withErrors(['pic' => 'Failed to store image. Please try again.']);
        }

        DB::table('student_form')->insert([
            'name' => $request->name,
            'father_name' => $request->father_name,
            'mobile_number' => $request->mobile,
            'cnic' => $request->cnic,
            'pic' => $path,
        ]);

        return redirect()->route('student-profile.create')->with('success', 'Profile saved successfully.');
    }
}
