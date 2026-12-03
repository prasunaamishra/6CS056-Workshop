
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h2>Register</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <br>

        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <div>
            <label>Confirm Password:</label>
            <input type="password"
                   name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</body>
</html>
