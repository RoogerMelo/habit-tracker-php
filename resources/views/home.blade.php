{{-- @dd($name, $habits) --}}

<h1>
    Welcome to Our Site
</h1>

<p>
    Hello, {{ $name }}! Here are your habits:
</p>

<ul>
    @foreach ($habits as $habit)
        <li>{{ $habit }}</li>
    @endforeach
</ul>

{{-- Uma opção --}}

@auth

    <p>Welcome back, {{ auth()->user()->name }}!</p>

@else

    <p>Please log in to see your habits.</p>

@endauth

{{-- Uma opção --}}

@guest

    <p>Welcome, guest! Please register to start tracking your habits.</p>   

@else

    <p>Welcome back, {{ auth()->user()->name }}! You are logged in.</p>

@endguest
