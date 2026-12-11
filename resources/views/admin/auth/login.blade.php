<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page - WIPACK</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            background-image: url('{{ asset('bootstrap-5.3.8-dist/images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            position: relative;
            margin: 0;
            padding: 0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }

        .btn-warning {
            background-color: #4CAF50;
            border-color: #4CAF50;
            color: #ffffff;
        }

        .btn-warning:hover {
            background-color: #43A047;
            border-color: #388E3C;
            color: #ffffff;
        }

        .btn-warning:active,
        .btn-warning:focus,
        .btn-warning:focus-visible,
        .btn-check:checked + .btn-warning,
        .btn-check:active + .btn-warning {
            background-color: #2e7d32 !important;
            border-color: #2e7d32 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.35) !important;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="card shadow">
            <div class="card-header text-white text-center py-3" style="background-color: #4CAF50;">
                <h4 class="mb-0 fw-bold">Admin Login</h4>
            </div>
            <div class="card-body p-4">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold">Login</button>
                </form>

                <div class="text-center mt-4 pt-2 text-muted border-top">
                    <small>Demo Login : admin@wipack.com / password123</small>
                </div>
            </div>
        </div>
    </div>
</body>

</html>