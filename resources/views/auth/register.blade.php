<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ticketour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .auth-card {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            border: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #28a745, #007bff);
        }

        .auth-logo {
            display: block;
            margin: 0 auto 1.5rem;
            max-height: 120px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .auth-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 2rem;
            color: #2c3e50;
            font-size: 1.75rem;
            text-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .form-label {
            color: #495057;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #dee2e6;
            padding: 0.75rem 1rem;
            background: #ffffff;
            color: #2c3e50;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.25);
            background: #ffffff;
            color: #2c3e50;
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .btn-success {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(40,167,69,0.3);
            width: 100%;
            font-size: 1rem;
            color: #ffffff;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #20c997, #1ba87e);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(40,167,69,0.4);
            color: #ffffff;
        }

        .text-link {
            text-decoration: none;
            font-size: 0.9rem;
            color: #007bff;
            font-weight: 500;
        }

        .text-link:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-weight: 500;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .auth-card {
                padding: 2rem;
                margin: 1rem;
            }

            .auth-title {
                font-size: 1.5rem;
            }

            .auth-logo {
                max-height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <!-- LOGO -->
        <img src="{{ asset('images/ticktick2.png') }}" alt="Logo" class="auth-logo">

        <h3 class="auth-title">Create Your Ticketour Account</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" id="name" required value="{{ old('name') }}" placeholder="Enter your full name">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" id="email" required value="{{ old('email') }}" placeholder="Enter your email">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required placeholder="Create a password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required placeholder="Confirm your password">
            </div>

            <button type="submit" class="btn btn-success w-100">Register</button>
        </form>

        <div class="text-center mt-3">
            <small>Already have an account? <a href="{{ route('login') }}" class="text-link">Sign In</a></small>
        </div>
    </div>
</body>
</html>