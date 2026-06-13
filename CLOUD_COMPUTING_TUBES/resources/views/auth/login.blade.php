@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-128px)] px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-8">
                <div class="text-center mb-10">
                    <h1 class="text-3xl font-bold text-slate-900 mb-2">Selamat Datang</h1>
                    <p class="text-slate-500">Silakan login untuk mengakses dashboard kelompok</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" 
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-hidden" 
                            required autofocus>
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" id="password" 
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-hidden" 
                            required>
                    </div>

                    <button type="submit" 
                        class="w-full bg-primary hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg transition-colors focus:ring-4 focus:ring-blue-200">
                        Masuk
                    </button>
                </form>
            </div>
            <div class="bg-slate-50 px-8 py-4 text-center">
                <p class="text-sm text-slate-600">Username: <span class="font-semibold text-slate-900">admin</span> | Password: <span class="font-semibold text-slate-900">admin123</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
