<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Program System')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Program Management</a>
            <a class="nav-link text-light" href="{{ url('/program-form') }}">Program Form</a>
            <a class="nav-link text-light" href="{{ route('questions.index') }}">View Questions</a>
            <a class="nav-link text-light" href="{{ route('questions.create') }}">Add Question</a>
            <a class="nav-link text-light" href="{{ route('student-profile.create') }}">Student Profile</a>
            <a class="nav-link text-light" href="{{ route('voting.create') }}">Voting</a>
        </div>
    </nav>

    <div class="container mt-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
