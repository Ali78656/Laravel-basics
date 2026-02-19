@extends('layouts.app')

@section('title', 'Student Profile')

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
        <h4 class="mb-0">👤 Student Profile</h4>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('student-profile.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Your full name" required maxlength="100">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="father_name" class="form-label">Father Name</label>
                <input type="text" name="father_name" id="father_name" class="form-control @error('father_name') is-invalid @enderror"
                       value="{{ old('father_name') }}" placeholder="Father's full name" required maxlength="100">
                @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile No <span class="text-muted">(11 digits)</span></label>
                <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror"
                       value="{{ old('mobile') }}" placeholder="e.g. 03001234567" required
                       pattern="[0-9]{11}" maxlength="11" minlength="11" inputmode="numeric">
                <div class="form-text">Enter 11 digits only, no spaces or dashes.</div>
                @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="cnic" class="form-label">CNIC <span class="text-muted">(13 digits with two dashes)</span></label>
                <input type="text" name="cnic" id="cnic" class="form-control @error('cnic') is-invalid @enderror"
                       value="{{ old('cnic') }}" placeholder="e.g. 35201-1234567-1" required
                       pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" maxlength="15">
                <div class="form-text">Format: 35201-1234567-1 (5 digits - 7 digits - 1 digit)</div>
                @error('cnic')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="pic" class="form-label">Picture <span class="text-muted">(PNG or JPEG)</span></label>
                <input type="file" name="pic" id="pic" class="form-control @error('pic') is-invalid @enderror"
                       accept=".png,.jpeg,.jpg" required>
                <div class="form-text">Upload a photo in PNG or JPEG format (max 2MB).</div>
                @error('pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    </div>
</div>

<script>
document.getElementById('cnic').addEventListener('input', function() {
    let digits = this.value.replace(/\D/g, '').slice(0, 13);
    let formatted = '';
    if (digits.length > 0) formatted += digits.slice(0, 5);
    if (digits.length > 5) formatted += '-' + digits.slice(5, 12);
    if (digits.length > 12) formatted += '-' + digits.slice(12, 13);
    this.value = formatted;
});
</script>
@endsection
