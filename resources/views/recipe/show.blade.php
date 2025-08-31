@extends('layouts.dash-layout')
@section('content')

<header class="sticky top-0 bg-white border-b border-border z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-4">
                <i data-lucide="book-open" class="h-8 w-8 text-primary"></i>
                <span class="text-xl font-bold">Recipe</span>
                <span class="text-muted-foreground">/</span>
                <span class="text-foreground">Show</span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/recipe" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium">
                    <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i>
                    Go Back
                </a>

                <a href="/recipe/{{ $recipes['id'] }}/edit" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-medium">
                    <i data-lucide="edit" class="mr-2 h-4 w-4"></i>
                    Edit
                </a>

                <form action="/recipe/{{ $recipes['id'] }}" method="POST" class="inline-flex">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium" onclick="return confirm('Are you sure you want to delete this recipe?')">
                        <i data-lucide="trash" class="mr-2 h-4 w-4"></i>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<div class="max-w-4xl mx-auto py-4">
    <!-- Recipe Card -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        
    <section class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                <!-- Image -->
                <div class="flex flex-col items-center justify-center gap-4">
                    <div class="aspect-video lg:aspect-square bg-green-500 rounded-lg flex items-center justify-center w-full p-1">
                        @if($recipes['image'])
                            <img src="{{ asset($recipes['image']) }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <i data-lucide="chef-hat" class="h-16 w-16 text-green-500/50"></i>
                        @endif
                    </div>
                </div>

                <!-- Info -->
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-foreground mb-4">{{ $recipes['name'] }}</h1>
                    <p class="text-lg text-muted-foreground mb-6">
                        {{ $recipes['description'] }}
                    </p>

                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-1 text-muted-foreground">
                            <i data-lucide="heart" class="h-5 w-5"></i>
                            <span class="text-base font-medium">{{ $favoritesCount }}</span>
                        </div>
                        <button id="share-btn" class="flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 border border-green-200 text-primary hover:bg-green-200 transition">
                            <i data-lucide="share-2" class="h-5 w-5"></i>
                            <span class="text-base font-medium">Share</span>
                        </button>
                    </div>
                    <div class="text-red-500 text-sm mt-1">Likes are counted only for 'Favorite API' calls.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="pb-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-10 gap-8">
                <!-- Ingredients -->
                <div class="lg:col-span-4">
                    <div class="card">
                        <div class="p-6 border-b border-border">
                            <h2 class="text-xl font-semibold flex items-center">
                                <i data-lucide="list" class="h-5 w-5 mr-2 text-primary"></i>
                                Ingredients
                            </h2>
                        </div>
                        <div class="p-4 pt-0">
                            <p class="text-foreground whitespace-pre-line">
                                {{ $recipes['ingredients'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Steps -->
                <div class="lg:col-span-6">
                    <div class="card">
                        <div class="p-6 border-b border-border">
                            <h2 class="text-xl font-semibold flex items-center">
                                <i data-lucide="clipboard-list" class="h-5 w-5 mr-2 text-primary"></i>
                                Steps
                            </h2>
                        </div>
                        <div class="p-4 pt-0">
                            <p class="text-foreground whitespace-pre-line">
                                {{ $recipes['steps'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
</div>

@endsection
