@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header Section -->
    <div class="mb-12 text-center">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Informasi Kelompok</h1>
        <p class="text-lg text-slate-600 max-w-2xl mx-auto">Tugas Besar Komputasi Awan 2026 - Implementasi High Availability Cluster dengan Load Balancer.</p>
    </div>

    <!-- Server Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase">Server IP Address</p>
                <p class="text-xl font-bold text-slate-900">{{ $serverInfo['ip'] }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-3 bg-indigo-100 rounded-lg text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase">Hostname</p>
                <p class="text-xl font-bold text-slate-900">{{ $serverInfo['hostname'] }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-3 bg-emerald-100 rounded-lg text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase">Last Request</p>
                <p class="text-xl font-bold text-slate-900">{{ $serverInfo['timestamp'] }}</p>
            </div>
        </div>
    </div>

    <!-- Team Grid -->
    <h2 class="text-2xl font-bold text-slate-900 mb-8">Anggota Kelompok</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8">
        @foreach($members as $member)
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden transition-transform hover:-translate-y-2">
            <div class="aspect-square bg-slate-200">
                <img src="{{ asset($member->foto_url) }}" alt="{{ $member->nama }}" class="w-full h-full object-cover">
            </div>
            <div class="p-5">
                <h3 class="font-bold text-slate-900 text-lg leading-tight mb-1">{{ $member->nama }}</h3>
                <p class="text-primary font-medium text-sm mb-3">{{ $member->nim }}</p>
                <div class="inline-block px-3 py-1 bg-slate-100 rounded-full text-xs font-semibold text-slate-600 uppercase">
                    {{ $member->jobdesk }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
