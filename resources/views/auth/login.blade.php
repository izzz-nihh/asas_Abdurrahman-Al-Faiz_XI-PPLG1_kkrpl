<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 600px;
            border-radius: 8px;
            overflow: hidden;
        }

        .login-header {
            background-color: #0d6efd;
            color: white;
            padding: 15px 25px;
            font-size: 25px;
            font-weight: 500;
        }

        .login-body {
            padding: 25px;
        }

        .form-control {
            padding: 10px;
        }

        .btn-login {
            background-color: #0d6efd;
            color: white;
            padding: 10px 20px;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card login-card shadow-sm mx-auto">

            <!-- Header -->
            <div class="login-header">
                Login
            </div>

            <!-- Form Login -->
            <div class="login-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('proses_login') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-3">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="remember"
                            name="remember"
                            value="1"
                        >
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <!-- Button -->
                    <button type="submit" class="btn btn-login">
                        Login
                    </button>

                </form>
            </div>

        </div>
    </div>

</body>
</html>