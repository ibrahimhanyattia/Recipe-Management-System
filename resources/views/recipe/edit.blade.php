    @extends('layouts.dash-layout')
    @section('content')

    <header class="sticky top-0 bg-white border-b border-border z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <i data-lucide="book-open" class="h-8 w-8 text-primary"></i>
                    <span class="text-xl font-bold">Recipe</span>
                    <span class="text-muted-foreground">/</span>
                    <span class="text-foreground">Update</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/recipe" class="btn-outline">Cancel</a>
                    <button type="submit" class="btn-primary" form="update-recipe-form">Update Recipe</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

        <form action="/recipe/{{ $recipes['id'] }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="update-recipe-form">
            @csrf
            @method('PUT')
                <div class="card">
                <div class="p-6 space-y-6">
                    <div class="flex flex-col md:flex-row gap-6 items-center">
                        <div class="flex-1 flex flex-col justify-center">
                            <label for="name" class="label">Recipe Name</label>
                            <input type="text" name="name" class="input w-96" value="{{ $recipes['name'] }}">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600 flex">
                                    <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="order-first md:order-last">
                            <div class="mt-1 flex items-center">
                                <span class="inline-block h-32 w-32 rounded-md bg-gray-200 overflow-hidden">

                                    @if($recipes['image'])
                                    <img id="image-preview" class="h-full w-full object-cover" src="{{ asset($recipes['image']) }}">
                                    <div id="camera-icon" class="h-full w-full flex items-center justify-center text-gray-700">
                                        <label class="label">Recipe Image</label>
                                    </div>
                                    @endif

                                </span>
                                <button type="button" id="upload-button" class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    Change
                                </button>
                                <input type="file" id="image-input" name="image" accept="image/*" class="hidden">
                            </div>
                            @error('image')
                                <p class="mt-2 text-sm text-red-600 flex">
                                    <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>  
                                      
                    <div>
                        <label for="description" class="label">Description</label>
                        <textarea name="description" rows="3" class="textarea">{{ $recipes['description'] }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600 flex">
                                <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="ingredients" class="label">Ingredients</label>
                        <textarea name="ingredients" rows="3" class="textarea">{{ $recipes['ingredients'] }}</textarea>
                        @error('ingredients')
                            <p class="mt-2 text-sm text-red-600 flex">
                                <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="steps" class="label">Steps</label>
                        <textarea name="steps" rows="3" class="textarea">{{ $recipes['steps'] }}</textarea>
                        @error('steps')
                            <p class="mt-2 text-sm text-red-600 flex">
                                <i data-lucide="alert-circle" class="mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                </div>
            </div>
        </form>
    </main>

    @endsection