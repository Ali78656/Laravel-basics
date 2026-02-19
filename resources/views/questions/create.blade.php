@extends('layouts.app')

@section('title', 'Add Question')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">📝 Add Question with Options</h4>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('questions.store') }}">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="eqb_co_id" class="form-label">Course ID <span class="text-muted">(optional)</span></label>
                    <input type="text" name="eqb_co_id" id="eqb_co_id" class="form-control @error('eqb_co_id') is-invalid @enderror"
                           value="{{ old('eqb_co_id') }}" placeholder="e.g. 242, 197">
                    @error('eqb_co_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="eqb_exam_id" class="form-label">Exam ID <span class="text-muted">(optional)</span></label>
                    <input type="number" name="eqb_exam_id" id="eqb_exam_id" class="form-control @error('eqb_exam_id') is-invalid @enderror"
                           value="{{ old('eqb_exam_id') }}" placeholder="e.g. 2, 4" min="1" step="1">
                    @error('eqb_exam_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="question" class="form-label">❓ Question</label>
                <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror"
                       value="{{ old('question') }}" placeholder="Enter your question here..." required maxlength="191">
                @error('question')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <p class="text-muted small mb-3">Add 4 options. <strong>Admin:</strong> click the radio next to the option that is the correct answer. <strong>User:</strong> will later see these as choices and select one.</p>

            <div class="mb-3">
                <label for="option_1" class="form-label">Option 1</label>
                <div class="input-group">
                    <span class="input-group-text" title="Mark as correct answer">
                        <input type="radio" name="correct_option" value="1" class="form-check-input me-0 @error('correct_option') is-invalid @enderror" {{ old('correct_option') == '1' ? 'checked' : '' }} required aria-label="Option 1 is correct">
                    </span>
                    <input type="text" name="option_1" id="option_1" class="form-control @error('option_1') is-invalid @enderror"
                           value="{{ old('option_1') }}" placeholder="First option" required maxlength="191">
                </div>
                @error('option_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="option_2" class="form-label">Option 2</label>
                <div class="input-group">
                    <span class="input-group-text" title="Mark as correct answer">
                        <input type="radio" name="correct_option" value="2" class="form-check-input me-0 @error('correct_option') is-invalid @enderror" {{ old('correct_option') == '2' ? 'checked' : '' }} aria-label="Option 2 is correct">
                    </span>
                    <input type="text" name="option_2" id="option_2" class="form-control @error('option_2') is-invalid @enderror"
                           value="{{ old('option_2') }}" placeholder="Second option" required maxlength="191">
                </div>
                @error('option_2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="option_3" class="form-label">Option 3</label>
                <div class="input-group">
                    <span class="input-group-text" title="Mark as correct answer">
                        <input type="radio" name="correct_option" value="3" class="form-check-input me-0 @error('correct_option') is-invalid @enderror" {{ old('correct_option') == '3' ? 'checked' : '' }} aria-label="Option 3 is correct">
                    </span>
                    <input type="text" name="option_3" id="option_3" class="form-control @error('option_3') is-invalid @enderror"
                           value="{{ old('option_3') }}" placeholder="Third option" required maxlength="191">
                </div>
                @error('option_3')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="option_4" class="form-label">Option 4</label>
                <div class="input-group">
                    <span class="input-group-text" title="Mark as correct answer">
                        <input type="radio" name="correct_option" value="4" class="form-check-input me-0 @error('correct_option') is-invalid @enderror" {{ old('correct_option') == '4' ? 'checked' : '' }} aria-label="Option 4 is correct">
                    </span>
                    <input type="text" name="option_4" id="option_4" class="form-control @error('option_4') is-invalid @enderror"
                           value="{{ old('option_4') }}" placeholder="Fourth option" required maxlength="191">
                </div>
                @error('correct_option')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('option_4')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-success">💾 Save Question</button>
        </form>
    </div>
</div>
@endsection
