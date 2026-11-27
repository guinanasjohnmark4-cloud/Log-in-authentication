@if(!auth()->check())
    <script>
        window.location.href = "{{ route('login') }}";
    </script>
@endif
    <form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit">
        Logout
    </button>
</form>
    {{ auth()->user()->name }}
    <h2>Welcome, {{ auth()->user()->name }}!</h2>
    <p>You are successfully logged in.</p>