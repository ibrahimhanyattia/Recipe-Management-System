@extends('layouts.web-layout')

@section('title', 'About')

@section('content')

    <section class="bg-gradient-to-br from-green-50 to-green-100 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-32 h-32 bg-gradient-to-br from-green-500 to-green-600 rounded-full mx-auto mb-6 flex items-center justify-center">
                <i data-lucide="chef-hat" class="h-16 w-16 text-white"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-foreground mb-4">Meet Chef Gordon Ramsay</h1>
            <p class="text-lg text-muted-foreground mb-8">
                World-renowned chef with over 20 years of culinary excellence
            </p>
            <div class="flex justify-center items-center mb-6">
                <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                <i data-lucide="star" class="h-6 w-6 text-yellow-400 fill-current"></i>
                <span class="ml-2 text-muted-foreground">Michelin Star Chef</span>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-6 text-center">The Journey</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="text-muted-foreground mb-4">
                        Chef Gordon Ramsay's journey began in his grandmother's kitchen in Tuscany, where he learned 
                        that cooking is not just about technique—it's about heart, tradition, and bringing people together.
                    </p>
                    <p class="text-muted-foreground mb-4">
                        After training in some of Europe's most prestigious kitchens, Chef Gordon Ramsay earned his first 
                        Michelin star at age 28. His philosophy centers on using the finest seasonal ingredients 
                        to create dishes that honor both tradition and innovation.
                    </p>
                    <p class="text-muted-foreground">
                        Today, he shares his passion through this platform, bringing restaurant-quality recipes 
                        into your home kitchen with detailed instructions and professional techniques.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-green-100 to-green-200 rounded-lg aspect-square flex items-center justify-center">
                    <img src="images/chef.webp" alt="Chef Gordon Ramsay" class="w-full h-full object-cover rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-secondary/30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Achievements & Recognition</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card text-center">
                    <div class="p-6">
                        <i data-lucide="award" class="h-12 w-12 text-primary mx-auto mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">Michelin Star</h3>
                        <p class="text-muted-foreground">Awarded for exceptional culinary excellence</p>
                    </div>
                </div>

                <div class="card text-center">
                    <div class="p-6">
                        <i data-lucide="users" class="h-12 w-12 text-primary mx-auto mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">50,000+ Students</h3>
                        <p class="text-muted-foreground">Taught culinary arts worldwide</p>
                    </div>
                </div>

                <div class="card text-center">
                    <div class="p-6">
                        <i data-lucide="heart" class="h-12 w-12 text-primary mx-auto mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">5 Cookbooks</h3>
                        <p class="text-muted-foreground">Bestselling author and culinary expert</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Culinary Philosophy</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="card">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 flex items-center">
                            <i data-lucide="clock" class="h-5 w-5 text-primary mr-2"></i>
                            Seasonal Ingredients
                        </h3>
                        <p class="text-muted-foreground">
                            Using only the freshest, seasonal ingredients to ensure maximum flavor and nutritional value.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 flex items-center">
                            <i data-lucide="star" class="h-5 w-5 text-primary mr-2"></i>
                            Technique Mastery
                        </h3>
                        <p class="text-muted-foreground">
                            Combining traditional techniques with modern innovation to create unforgettable culinary experiences.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 flex items-center">
                            <i data-lucide="heart" class="h-5 w-5 text-primary mr-2"></i>
                            Passion for Teaching
                        </h3>
                        <p class="text-muted-foreground">
                            Sharing knowledge and inspiring others to discover the joy of cooking through detailed guidance.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 flex items-center">
                            <i data-lucide="users" class="h-5 w-5 text-primary mr-2"></i>
                            Community Focus
                        </h3>
                        <p class="text-muted-foreground">
                            Believing that food brings people together and creates lasting memories and connections.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-br from-green-50 to-green-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-foreground mb-4">Ready to Start Cooking?</h2>
            <p class="text-lg text-muted-foreground mb-8 max-w-2xl mx-auto">
                Join thousands of home cooks who have transformed their kitchens with Chef Gordon's expert guidance and recipes.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('website.all-recipes') }}" class="btn-primary text-lg px-8 py-3">Browse Recipes</a>
                <a href="{{ route('website.contact') }}" class="btn-primary text-lg px-8 py-3">Get in Touch</a>
            </div>
        </div>
    </section>

@endsection