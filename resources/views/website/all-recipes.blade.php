@extends('layouts.web-layout')

@section('title', 'All Recipes')

@section('content')

<!-- Header Section -->
    <section class="bg-gradient-to-br from-green-50 to-green-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-foreground mb-4">All Recipes</h1>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto mb-8">
                    Discover our complete collection of carefully curated recipes from around the world.
                </p>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Count -->
            <div class="mb-6 w-40 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <p class="text-muted-foreground">{{ count($recipes) }} Recipes Available</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Recipe Card -->
                @forelse($recipes as $recipe)
                    <div class="card group hover:shadow-lg transition-all duration-300 recipe-card">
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
        </div>
    </section>

@endsection