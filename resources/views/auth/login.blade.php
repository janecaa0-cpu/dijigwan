<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="snow"></div>
<div class="container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-content">
            <h1>Hi! Diji Chingku!</h1>
            <p>Please log in first</p>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">

        <div class="login-wrapper">
            <h2 class="login-title">Login</h2>

            <div class="login-box">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <label>Email</label>
                    <input type="email" name="email" required>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit">Login</button>

                    <div class="register-link">
                        <p>Don't have any acc? please
                            <a href="{{ route('register') }}">Register</a>
                        </p>
                    </div>

                </form>
            </div>
        </div>

    </div>

</div>

</body>
</html>
