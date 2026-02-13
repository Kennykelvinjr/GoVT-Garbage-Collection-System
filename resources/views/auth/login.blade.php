<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Login - GCMS</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/ltr/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ltr/layout.css') }}">

    <style>
        body {
            background: url("{{ asset('img/garbage.png') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        /* Optional: dark overlay for readability */
        .content-wrapper {
            background: rgba(0, 0, 0, 0.45);
        }

        .card {
            border-radius: 12px;
        }
    </style>

</head>
<body>

    <div class="main-wrapper">
        <div class="content-wrapper d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="card w-100" style="max-width: 400px;">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h4 class="mb-0">Sign In</h4>
                        <p class="text-muted">Enter your credentials to access your account.</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Sign In</button>
                        </div>
                    </form>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
