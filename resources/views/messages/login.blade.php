<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message inbox login</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; background: #0a0a0f; color: #f0f0f5; font: 16px Arial, sans-serif; }
        main { width: min(100%, 400px); padding: 2rem; background: #13131a; border: 1px solid rgba(255,255,255,.1); border-radius: 1rem; }
        h1 { margin-top: 0; }
        label { display: block; margin: 1rem 0 .5rem; }
        input, button { width: 100%; padding: .8rem 1rem; border-radius: .5rem; font: inherit; }
        input { border: 1px solid #44445a; background: #0a0a0f; color: #f0f0f5; }
        button { margin-top: 1rem; border: 0; background: #4f9cf9; color: #0a0a0f; font-weight: 700; cursor: pointer; }
        .error { color: #ff9a9a; }
        a { color: #8dbdff; }
    </style>
</head>
<body>
    <main>
        <h1>Message inbox</h1>
        <p>Enter your inbox password to view contact messages.</p>
        <form action="{{ route('messages.authenticate') }}" method="POST">
            @csrf
            <label for="password">Inbox password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
            <button type="submit">Open inbox</button>
        </form>
        <p><a href="{{ url('/') }}">Back to portfolio</a></p>
    </main>
</body>
</html>
