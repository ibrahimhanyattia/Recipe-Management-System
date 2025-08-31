@extends('layouts.web-layout')

@section('title', 'Home')

@section('content')
   
    <!-- Hero Section -->
    <div class="relative min-h-[80vh] flex items-center justify-center">

        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('images/hero-image.jpg');">
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center mb-6">
                <i data-lucide="chef-hat" class="h-16 w-16 text-white mr-4"></i>
                <div class="flex items-center">
                    <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                </div>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Master Chef's
                <span class="block text-transparent bg-gradient-to-r from-green-400 to-green-600 bg-clip-text">
                    Secret Recipes
                </span>
            </h1>
            
            <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-2xl mx-auto">
                Discover authentic, time-tested recipes from a world-renowned chef. 
                Transform your kitchen into a culinary masterpiece.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('website.all-recipes') }}" class="btn-hero">Explore Recipes</a>
                <a href="{{ route('website.about') }}" class="btn-hero">Meet the Chef</a>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-background to-transparent"></div>
    </div>

    <!-- Recent Recipes Section -->
    <section class="py-16 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Recent Recipes</h2>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto">
                    Discover our latest culinary creations, carefully crafted and tested in our professional kitchen.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Recipe Card -->

                @forelse ($recipes as $recipe)
                    <div class="card group hover:shadow-lg transition-all duration-300 recipe-card" data-category="Main Course" data-title="Truffle Risotto" data-description="Creamy Arborio rice cooked with wild mushrooms and finished with black truffle oil.">
                        <div class="aspect-video bg-gradient-to-br from-green-100 to-green-200 rounded-t-lg flex items-center justify-center">
                            @if($recipe['image'])
                                <img src="{{ asset($recipe['image']) }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <i data-lucide="chef-hat" class="h-16 w-16 text-green-500/50"></i>
                            @endif
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2 group-hover:text-primary transition-colors">{{ $recipe['name'] }}</h3>
                            <p class="text-muted-foreground text-sm mb-4">
                                {{ $recipe['description'] }}
                            </p>
                            <a href="/show/{{ $recipe['id'] }}" class="btn-outline w-full text-center">View Recipe</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8">
                        <p class="text-muted-foreground">No recipes available.</p>
                    </div>
                @endforelse

            </div>

            <div class="text-center mt-12">
                <a href="{{route('website.all-recipes')}}" class="btn-primary text-lg px-8 py-3">View All Recipes</a>
            </div>
        </div>
    </section>

@endsection