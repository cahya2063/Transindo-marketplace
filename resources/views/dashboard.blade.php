
<h1>Selamat Datang, {{ auth()->user()->name }}</h1>

<p>
    Role: {{ auth()->user()->role }}
</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
