<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .login-box {
            max-width: 400px;
            margin: 100px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h3 class="title">Login</h3>

    <form method="POST" action="{{ route('v1.user.login') }}">
        @csrf

        <!-- LOGIN (EMAIL OR PHONE) -->
        <div class="mb-3">
            <label>Email or Phone</label>
            <input type="text" name="login" class="form-control" required
                   placeholder="Enter email or phone">
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>

        <p class="text-center mt-3">
            Don't have an account?
            <a href="{{ route('user.register') }}">Register</a>
        </p>

    </form>

</div>

</body>
</html>