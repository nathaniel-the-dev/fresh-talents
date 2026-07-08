<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="color-scheme" content="dark light" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Fresh Talents</title>
</head>

<body class="bg-black text-white font-hanken-grotesk">
    <div class="px-10">
        <nav class="flex justify-between items-center py-4 border-b border-white/10">
            <div>
                <a href="/"><img src="{{Vite::asset('resources/images/logo.svg')}}" alt=""></a>
            </div>

            <div class="space-x-6 font-bold">
                <a href="/jobs">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Salaries</a>
                <a href="#">Companies</a>
            </div>

            @auth
                <div class="flex items-center space-x-6 font-bold">
                    <a href="/jobs/create">Post a Job</a>
                    <form action="{{route('logout')}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-white/70 hover:text-white">Log Out</button>
                    </form>
                </div>
            @endauth

            @guest
                <div class="space-x-6 font-bold">
                    <a href="{{route('register')}}">Sign Up</a>
                    <a href="{{route('login')}}">Log In</a>
                </div>
            @endguest
        </nav>

        <main class="mt-10 py-10 max-w-[986px] mx-auto">{{$slot}}</main>
    </div>
</body>

</html>