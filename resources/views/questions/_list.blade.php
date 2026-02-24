@if(isset($courseId) && $courseId !== '')
    <div class="text-muted small mb-3">Showing questions for Course ID: <strong>{{ $courseId }}</strong></div>
@endif

@if($questions->isEmpty())
    <div class="alert alert-info">No questions found. <a href="{{ route('questions.create') }}">Add First Question</a></div>
@else
    @foreach($questions as $index => $q)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light py-2">
                <strong>Q{{ $index + 1 }}.</strong> {{ $q->eqb_question }}
            </div>
            <div class="card-body">
                @foreach($q->options as $opt)
                    <div class="form-check py-1 d-flex align-items-center">
                        <input type="radio"
                               class="form-check-input"
                               disabled
                               {{ $opt->eqbd_correct_option == '1' ? 'checked' : '' }}
                               id="q{{ $q->id }}-opt{{ $opt->id }}"
                               name="q{{ $q->id }}">
                        <label class="form-check-label ms-2 {{ $opt->eqbd_correct_option == '1' ? 'text-success fw-semibold' : '' }}"
                               for="q{{ $q->id }}-opt{{ $opt->id }}">
                            {{ $opt->eqbd_options }}
                            @if($opt->eqbd_correct_option == '1')
                                <span class="badge bg-success ms-1">Correct ✔</span>
                            @endif
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
@endif
