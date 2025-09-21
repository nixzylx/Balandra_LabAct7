<h1>Login</h1>

@if (session('success'))
    <div style="color: green;">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <input name="email" type="email" placeholder="Email" required value="{{ old('email') }}">
    <br><br>
    <input name="password" type="password" placeholder="Password" required>
    @error('email') <div style="color: red;">{{ $message }}</div> @enderror
    <br><br>
    <button type="submit">Login</button>
</form>