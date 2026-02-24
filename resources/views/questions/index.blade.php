@extends('layouts.app')

@section('title', 'View Questions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="mb-0">📋 Questions with Options & Correct Answer</h4>
    <a href="{{ route('questions.create') }}" class="btn btn-primary">➕ Add Question Here</a>
</div>

<form id="courseFilterForm" method="get" action="{{ route('questions.index') }}" class="card shadow-sm mb-4 p-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="course_id" class="form-label mb-0">🔍 Filter by Course ID</label>
            <input type="text" name="course_id" id="course_id" class="form-control"
                   value="{{ old('course_id', $courseId ?? '') }}" placeholder="e.g. 197, 242, 514">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('questions.index') }}" id="clearFilter" class="btn btn-outline-secondary">Clear</a>
        </div>
    </div>
</form>

<div id="questions-container">
    @include('questions._list')
</div>

<script>
document.getElementById('courseFilterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var courseId = document.getElementById('course_id').value;
    var url = '{{ route("questions.index") }}' + (courseId ? '?course_id=' + encodeURIComponent(courseId) : '');
    var container = document.getElementById('questions-container');

    container.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
        .then(function(r) { return r.text(); })
        .then(function(html) { container.innerHTML = html; })
        .catch(function() { container.innerHTML = '<div class="alert alert-danger">Error loading questions. Please try again.</div>'; });
});

document.getElementById('clearFilter').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('course_id').value = '';
    document.getElementById('courseFilterForm').dispatchEvent(new Event('submit'));
});
</script>
@endsection
