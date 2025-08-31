@extends('layouts.auth')

@section('title', 'Login')

@section('content')

    <div class="card shadow-lg">
            <div class="p-6 text-center border-b border-border">
                <h1 class="text-2xl font-bold">Admin Login</h1>
                <p class="text-muted-foreground mt-2">
                    Enter your credentials to access the dashboard
                </p>
            </div>
            <div class="p-6">

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label for="email" class="label">Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-3 top-3 h-4 w-4 text-muted-foreground"></i>
                            <input type="email" name="email" class="input pl-10"/>
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 flex">
                                    <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="password" class="label">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-3 top-3 h-4 w-4 text-muted-foreground"></i>
                            <input type="password" name="password" class="input pl-10"/>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 flex">
                                    <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        Login
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('website.home') }}" class="text-sm text-primary hover:underline">
                        ← Back to website
                    </a>
                </div>
            </div>
        </div>
@endsection
