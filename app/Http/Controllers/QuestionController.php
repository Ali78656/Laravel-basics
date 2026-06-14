<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * Show all questions with options and correct answer (filled bubble).
     * Filter by course_id (eqb_co_id) when provided.
     */
    public function index(Request $request): View
    {
        $query = DB::table('exam_question_bank')->orderBy('id', 'desc');

        $courseId = $request->query('course_id');
        if ($courseId !== null && $courseId !== '') {
            $query->where('eqb_co_id', $courseId);
        }

        $questions = $query->get();

        foreach ($questions as $q) {
            $q->options = DB::table('exam_question_bank_details')
                ->where('eqbd_qb_id', $q->id)
                ->orderBy('id')
                ->get();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return view('questions._list', compact('questions', 'courseId'));
        }

        return view('questions.index', compact('questions', 'courseId'));
    }

    /**
     * Show the form to add a question with 4 options.
     */
    public function create(): View
    {
        return view('questions.create');
    }

    /**
     * Save question to exam_question_bank and 4 options to exam_question_bank_details here.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'question' => ['required', 'string', 'max:191'],
            'option_1' => ['required', 'string', 'max:191'],
            'option_2' => ['required', 'string', 'max:191'],
            'option_3' => ['required', 'string', 'max:191'],
            'option_4' => ['required', 'string', 'max:191'],
            'correct_option' => ['required', 'in:1,2,3,4'],
            'eqb_co_id' => ['nullable', 'string', 'max:191'],
            'eqb_exam_id' => ['nullable', 'integer'],
        ], [
            'question.required' => 'Please enter the question.',
            'option_1.required' => 'Option 1 is required.',
            'option_2.required' => 'Option 2 is required.',
            'option_3.required' => 'Option 3 is required.',
            'option_4.required' => 'Option 4 is required.',
            'correct_option.required' => 'Please select the correct option.',
            'correct_option.in' => 'Correct option must be 1, 2, 3, or 4.',
        ]);

        $coId = $request->filled('eqb_co_id') ? $request->eqb_co_id : null;
        $examId = $request->filled('eqb_exam_id') ? (int) $request->eqb_exam_id : null;
        $entryUserId = auth()->check() ? (string) auth()->id() : '1';

        $questionId = DB::table('exam_question_bank')->insertGetId([
            'eqb_co_id' => $coId,
            'eqb_exam_id' => $examId,
            'esb_oes_id' => null,
            'eqb_question' => $request->question,
            'entry_user_id' => $entryUserId,
        ]);

        $options = [
            1 => $request->option_1,
            2 => $request->option_2,
            3 => $request->option_3,
            4 => $request->option_4,
        ];
        $correctOption = (int) $request->correct_option;

        foreach ($options as $optionNumber => $optionText) {
            DB::table('exam_question_bank_details')->insert([
                'eqbd_qb_id' => $questionId,
                'eqbd_co_id' => $coId,
                
                'eqbd_options' => $optionText,
                'eqbd_correct_option' => $optionNumber === $correctOption ? '1' : '0',
            ]);
        }

        return redirect()->route('questions.create')->with('success', 'Question and options saved successfully.');
    }
}
