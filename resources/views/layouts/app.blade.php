<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Task Management')
    </title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    <div class="app-wrapper">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        <div class="main-wrapper">

            {{-- Navbar --}}
            @include('partials.navbar')

            {{-- Main Content --}}
            <main class="main-content">

                {{-- Flash Message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif


                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->has('member'))
                    <div class="alert alert-danger">
                        {{ $errors->first('member') }}
                    </div>
                @endif


                @yield('content')

            </main>

        </div>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>
</html>