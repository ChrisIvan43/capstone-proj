<h1>Teacher Dashboard</h1>

<p>Welcome, {{ auth()->user()->name }}</p>

<p>Role: {{ auth()->user()->role }}</p>

<a href="{{ route('profile.edit') }}">Profile</a>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>