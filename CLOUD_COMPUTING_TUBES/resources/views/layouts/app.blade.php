<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary: #3b82f6;
            --color-secondary: #64748b;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <div class="min-h-screen flex flex-col">
        @auth
        <nav class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="text-xl font-bold text-primary">Kelompok Tubes</span>
                    </div>
                    <div class="flex items-center">
                        <span class="mr-4 text-slate-600">Halo, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        @endauth

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-6">
            <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
                &copy; {{ date('Y') }} Tugas Besar Komputasi Awan. All rights reserved.
            </div>
        </footer>
    </div>
</body>
</html>
