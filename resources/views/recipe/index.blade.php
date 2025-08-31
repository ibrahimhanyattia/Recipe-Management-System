
    @extends('layouts.dash-layout')
    @section('content')

<div class="p-8">
    <div class="tab-content">
            <div class="flex justify-between items-center mb-6">
                <div class="border border-gray-200 rounded-md bg-white px-3 py-2">
                    <div class="text-sm text-gray-500" >{{ count($recipes) }} recipes found</div>
                </div>
                <div class="flex items-center space-x-4">
                    <form action="/recipe" method="GET" class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400"></i>
                        <input type="text" name="search" placeholder="Search recipes..." class="pl-10 pr-4 py-2 w-64 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </form>
                    <a href="/recipe/create" class="bg-green-600 text-white px-4 py-2 rounded-lg flex items-center space-x-2 hover:bg-green-700 transition-colors">
                        <i data-lucide="plus" class="h-5 w-5"></i>
                        Add New
                    </a>
                </div>
            </div>
            
            <!-- Success Message -->
            @if(session('success'))
                <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-6" role="alert">
                    <div class="flex">
                        <div>
                            <i class="fas fa-check-circle mr-2"></i>
                        </div>
                        <div>
                            <p class="font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-border">
                            <tr>
                                <th class="text-left p-4 font-semibold text-gray-600">ID</th>
                                <th class="text-left p-4 font-semibold">Recipe</th>
                                <th class="text-left p-4 font-semibold">Ingredients</th>
                                <th class="text-left p-4 font-semibold">Steps</th>
                                <th class="text-left p-4 font-semibold">Likes</th>
                                <th class="text-left p-4 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($recipes as $recipe)
                                <tr class="border-b border-border hover:bg-secondary/30">
                                    <td class="p-4 font-medium">{{ $loop->iteration }}</td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center">
                                                @if($recipe['image'])
                                                    <img src="{{ asset($recipe['image']) }}" class="h-11 w-11 rounded-lg object-cover">
                                                @else
                                                    <i data-lucide="chef-hat" class="h-8 w-8 text-white"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h3 class="font-semibold">{{ $recipe['name'] }}</h3>
                                                <p class="truncate-text text-sm text-muted-foreground">{{ $recipe['description'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <p class="truncate-text">{{ $recipe['ingredients'] }}</p>
                                    </td>
                                    <td class="p-4">
                                        <p class="truncate-text">{{ $recipe['steps'] }}</p>
                                    </td>
                                    <td class="text-center p-4 font-medium">{{ $recipe->favorites_count }}</td>
                                    <td class="p-4">
                                        <div class="flex space-x-3">
                                            <a href="/recipe/{{ $recipe['id'] }}" class="text-blue-600 hover:text-blue-800"><i data-lucide="eye" class="h-5 w-5"></i></a>
                                            <a href="/recipe/{{ $recipe['id'] }}/edit" class="text-green-600 hover:text-green-800"><i data-lucide="edit" class="h-5 w-5"></i></a>

                                            <form action="/recipe/{{ $recipe['id'] }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure you want to delete this recipe?')">
                                                    <i data-lucide="trash-2" class="h-5 w-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-gray-500">No recipes found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @endsection