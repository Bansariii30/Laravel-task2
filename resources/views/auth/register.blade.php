<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1.5.10/css/pico.min.css">
    <style>
        body { max-width: 560px; margin: 3rem auto; }
    </style>
    @if (config('services.recaptcha.site_key'))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
</head>
<body>
    <main>
        <h2>Register</h2>
        @if ($errors->any())
            <article role="alert">
                <strong>Error</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </article>
        @endif
        <form method="POST" action="{{ route('auth.register') }}">
            @csrf
            <div class="grid">
                <label>First name
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                </label>
                <label>Last name
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                </label>
            </div>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Phone
                <input type="text" name="phone" value="{{ old('phone') }}" required>
            </label>
            <div class="grid">
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <label>Confirm password
                    <input type="password" name="password_confirmation" required>
                </label>
            </div>
            @if (config('services.recaptcha.site_key'))
                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @endif
            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </main>
</body>
</html>


