@extends('layouts.app')

@section('title', 'Program Form')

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
        <h4 class="mb-0">Create Program Session</h4>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('program-form.submit') }}">
            @csrf
            <div class="mb-3">
                <label for="program" class="form-label">🎓 Program</label>
                <select name="program" id="program" class="form-select @error('program') is-invalid @enderror" required>
                    <option value="" selected disabled>Select Program</option>
                    <option value="1" {{ old('program') == '1' ? 'selected' : '' }}>BSCS</option>
                    <option value="2" {{ old('program') == '2' ? 'selected' : '' }}>BSIT</option>
                    <option value="3" {{ old('program') == '3' ? 'selected' : '' }}>BSAI</option>
                </select>
                @error('program')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="session_id" class="form-label">📅 Session</label>
                <select name="session_id" id="session_id" class="form-select @error('session_id') is-invalid @enderror" required>
                    <option value="" selected disabled>Select Session</option>
                    <option value="1" {{ old('session_id') == '1' ? 'selected' : '' }}>🍂 Fall 2025</option>
                    <option value="2" {{ old('session_id') == '2' ? 'selected' : '' }}>🌸 Spring 2026</option>
                </select>
                @error('session_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">⚡ Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="" selected disabled>Select Status</option>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>✅ Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>❌ Inactive</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-success">
                💾 Submit
            </button>
        </form>
    </div>
</div>
@endsection
