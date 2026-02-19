<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProgramFormController extends Controller
{
    public function index(): View
    {
        return view('program_form');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'program' => ['required', 'in:1,2'],
            'session_id' => ['required', 'in:1,2'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'program.required' => 'Please select a program.',
            'session_id.required' => 'Please select a session.',
            'status.required' => 'Please select a status.',
        ]);

        DB::table('sessions_program')->insert([
            'user_id' => auth()->id() ?? 0,
            'prog_id' => (int) $request->program,
            's_id' => (int) $request->session_id,
            'status' => $request->status,
        ]);

        return redirect()->route('program-form')->with('success', 'Saved successfully.');
    }
}
