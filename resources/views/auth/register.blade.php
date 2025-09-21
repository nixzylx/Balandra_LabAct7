<h1>Register</h1>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input name="name" placeholder="Name" required value="{{ old('name') }}">
    @error('name') <div>{{ $message }}</div> @enderror
    <br><br>
    <input name="email" type="email" placeholder="Email" required value="{{ old('email') }}">
    @error('email') <div>{{ $message }}</div> @enderror
    <br><br>
    <input name="password" type="password" placeholder="Password" required>
    @error('password') <div>{{ $message }}</div> @enderror
    <br><br>
    <input name="password_confirmation" type="password" placeholder="Confirm Password" required>
    <br><br>
    <button type="submit">Register</button>
</form>