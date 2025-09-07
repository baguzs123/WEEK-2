@extends('layouts.app')

@section('title', 'Welcome')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">
        Welcome to Laravel with Tailwind CSS
    </h1>
    <p class="mt-2 text-gray-600">
        Praktikum Cloud Computing - Week 2
    </p>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Hero Section -->
    <div class="card text-center">
        <div class="mb-6">
            <h2 class="text-4xl font-bold text-gradient mb-4">
                Laravel + Tailwind CSS
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Selamat datang di aplikasi Laravel dengan Tailwind CSS yang telah berhasil dikonfigurasi 
                di Google Cloud Shell environment.
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <button class="btn-primary">
                Explore Features
            </button>
            <button class="btn-secondary">
                View Documentation
            </button>
        </div>
    </div>

    <!-- Features Grid -->
    <div class="grid md:grid-cols-3 gap-6">
        <!-- Laravel Feature -->
        <div class="card">
            <div class="mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.642 5.43a.364.364 0 0 1 .014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 0 1-.188.326L9.93 23.949a.316.316 0 0 1-.066.02c-.018.006-.037.009-.056.009-.019 0-.038-.003-.056-.009a.317.317 0 0 1-.066-.02l-9.026-5.194A.378.378 0 0 1 .467 18.43v-5.149c0-.135.073-.26.189-.326l4.323-2.49V5.531A.378.378 0 0 1 5.167 5.205L14.193.01a.378.378 0 0 1 .122-.01c.041 0 .082.007.122.01l9.026 5.194a.378.378 0 0 1 .179.236zM9.746 22.607l8.253-4.746v-4.65l-4.323 2.49a.378.378 0 0 1-.189.051.378.378 0 0 1-.189-.051l-3.552-2.044v8.95zm-8.925-9.924v8.95l8.253-4.746v-8.95l-8.253 4.746z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Laravel Framework</h3>
            <p class="text-gray-600">
                PHP framework yang powerful dengan fitur lengkap untuk rapid application development.
            </p>
        </div>

        <!-- Tailwind CSS Feature -->
        <div class="card">
            <div class="mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.001,4.8c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 C13.666,10.618,15.027,12,18.001,12c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C16.337,6.182,14.976,4.8,12.001,4.8z M6.001,12c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 C7.666,17.818,9.027,19.2,12.001,19.2c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C10.337,13.382,8.976,12,6.001,12z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tailwind CSS</h3>
            <p class="text-gray-600">
                Utility-first CSS framework untuk membangun interface yang modern dan responsive.
            </p>
        </div>

        <!-- Cloud Shell Feature -->
        <div class="card">
            <div class="mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.35 10.04A7.49 7.49 0 0 0 12 4C9.11 4 6.6 5.64 5.35 8.04A5.994 5.994 0 0 0 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Google Cloud Shell</h3>
            <p class="text-gray-600">
                Development environment di cloud yang sudah dikonfigurasi dengan semua tools yang diperlukan.
            </p>
        </div>
    </div>

    <!-- System Information -->
    <div class="card">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">System Information</h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <h4 class="font-medium text-gray-700 mb-2">Environment</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    <li><span class="font-medium">Laravel Version:</span> {{ app()->version() }}</li>
                    <li><span class="font-medium">PHP Version:</span> {{ PHP_VERSION }}</li>
                    <li><span class="font-medium">Environment:</span> {{ app()->environment() }}</li>
                    <li><span class="font-medium">Debug Mode:</span> {{ config('app.debug') ? 'Enabled' : 'Disabled' }}</li>
                </ul>
            </div>
            <div>
                <h4 class="font-medium text-gray-700 mb-2">Database</h4>
                <ul class="space-y-1 text-sm text-gray-600">
                    <li><span class="font-medium">Connection:</span> {{ config('database.default') }}</li>
                    <li><span class="font-medium">Database:</span> {{ config('database.connections.mysql.database') }}</li>
                    <li><span class="font-medium">Host:</span> {{ config('database.connections.mysql.host') }}</li>
                    <li><span class="font-medium">Port:</span> {{ config('database.connections.mysql.port') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection