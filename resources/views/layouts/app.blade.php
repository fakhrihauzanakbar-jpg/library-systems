<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <header>
        <h1>Library System</h1>
        <p>Sistem Informasi Perpustakaan</p>
    </header>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a> |
        <a href="{{ route('books.index') }}">Books</a> |
        <a href="{{ route('categories.index') }}">Categories</a> |
        <a href="{{ route('members.index') }}">Members</a> |
        <a href="{{ route('loans.index') }}">Loans</a>

        @can('manage-users')
            | <a href="{{ route('users.index') }}">Users</a>
        @endcan

        @auth
            | <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <hr>

    <main>
        @if(session('success'))
            <p style="color: green;">
                {{ session('success') }}
            </p>
        @endif

        @yield('content')
    </main>

    <hr>

    <footer>
        <p>Library System &copy; {{ date('Y') }}</p>
    </footer>

</body>
</html>
