@extends('layouts.web-layout')

@section('title', 'Show')

@section('content')

    <div class="bg-secondary/30 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{route('website.home')}}" class="text-muted-foreground hover:text-primary">Home</a>
                <i data-lucide="chevron-right" class="h-4 w-4 text-muted-foreground"></i>
                <a href="{{route('website.all-recipes')}}" class="text-muted-foreground hover:text-primary">Recipes</a>
                <i data-lucide="chevron-right" class="h-4 w-4 text-muted-foreground"></i>
                <span class="text-foreground">{{ $recipes['name'] }}</span>
            </nav>
        </div>
    </div>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                <!-- Image -->
                <div class="flex flex-col items-center justify-center gap-4">
                    <div class="aspect-video lg:aspect-square bg-green-500 rounded-lg flex items-center justify-center w-full p-1">
                        @if($recipes['image'])
                            <img src="{{ asset($recipes['image']) }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <i data-lucide="chef-hat" class="h-8 w-8 text-green-500"></i>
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
    <section class="pb-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                <!-- Ingredients -->
                <div class="lg:col-span-2">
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
                <div class="lg:col-span-3">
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


    <!-- Other Recipes -->
    <section class="pb-16 bg-secondary/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-2xl font-bold mb-8">Other Recipes</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @forelse($otherRecipes as $otherRecipe)
                    <div class="card group hover:shadow-lg transition-all duration-300">
                        <div class="aspect-video bg-gradient-to-br from-green-100 to-green-200 rounded-t-lg flex items-center justify-center">
                            @if($otherRecipe['image'])
                                <img src="{{ asset($otherRecipe['image']) }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <i data-lucide="chef-hat" class="h-16 w-16 text-green-500/50"></i>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-2">{{ $otherRecipe['name'] }}</h3>
                            <p class="text-muted-foreground text-sm mb-4">{{ $otherRecipe['description'] }}</p>
                            <a href="/show/{{ $otherRecipe['id'] }}" class="btn-outline text-sm">View Recipe</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8">
                            <p class="text-muted-foreground">No other recipes available.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

@endsection