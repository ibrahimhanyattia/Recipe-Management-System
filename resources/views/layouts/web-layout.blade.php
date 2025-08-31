<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef's Kitchen - @yield('title', 'World-Class Recipes')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        :root {
            --background: 0 0% 100%;
            --foreground: 142 65% 15%;
            --card: 0 0% 100%;
            --card-foreground: 142 65% 15%;
            --popover: 0 0% 100%;
            --popover-foreground: 142 65% 15%;
            --primary: 142 76% 36%;
            --primary-foreground: 0 0% 98%;
            --primary-light: 142 76% 50%;
            --primary-dark: 142 76% 25%;
            --secondary: 120 20% 97%;
            --secondary-foreground: 142 65% 15%;
            --muted: 120 20% 97%;
            --muted-foreground: 142 30% 45%;
            --accent: 142 40% 92%;
            --accent-foreground: 142 65% 15%;
            --destructive: 0 84.2% 60.2%;
            --destructive-foreground: 0 0% 98%;
            --border: 142 20% 88%;
            --input: 142 20% 88%;
            --ring: 142 76% 36%;
            --radius: 0.5rem;
        }
        
        .bg-background { background-color: hsl(var(--background)); }
        .bg-foreground { background-color: hsl(var(--foreground)); }
        .bg-primary { background-color: hsl(var(--primary)); }
        .bg-primary-dark { background-color: hsl(var(--primary-dark)); }
        .bg-primary-light { background-color: hsl(var(--primary-light)); }
        .bg-secondary { background-color: hsl(var(--secondary)); }
        .bg-muted { background-color: hsl(var(--muted)); }
        .bg-accent { background-color: hsl(var(--accent)); }
        .bg-destructive { background-color: hsl(var(--destructive)); }
        .bg-card { background-color: hsl(var(--card)); }
        
        .text-foreground { color: hsl(var(--foreground)); }
        .text-primary { color: hsl(var(--primary)); }
        .text-primary-foreground { color: hsl(var(--primary-foreground)); }
        .text-secondary-foreground { color: hsl(var(--secondary-foreground)); }
        .text-muted-foreground { color: hsl(var(--muted-foreground)); }
        .text-accent-foreground { color: hsl(var(--accent-foreground)); }
        .text-destructive-foreground { color: hsl(var(--destructive-foreground)); }
        .text-card-foreground { color: hsl(var(--card-foreground)); }
        
        .border-border { border-color: hsl(var(--border)); }
        .border-input { border-color: hsl(var(--input)); }
        
        .ring-ring { ring-color: hsl(var(--ring)); }
        
        .gradient-hero {
            background: linear-gradient(135deg, hsl(var(--primary-dark)), hsl(var(--primary)));
        }
        
        .btn-primary {
            background-color: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover, .btn-primary.active {
            background-color: hsl(var(--primary-light));
        }
        
        .btn-outline {
            background-color: transparent;
            color: hsl(var(--foreground));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline:hover, .btn-outline.active {
            background-color: hsl(var(--accent));
        }
        
        .btn-hero {
            background: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--primary-light)));
            color: hsl(var(--primary-foreground));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1.125rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px hsl(var(--primary) / 0.25);
        }
        
        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px hsl(var(--primary) / 0.35);
        }
        
        .card {
            background-color: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .input, .textarea {
            background-color: hsl(var(--background));
            border: 1px solid hsl(var(--input));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 0.75rem;
            transition: all 0.2s ease;
            width: 100%;
        }
        
        .input:focus, .textarea:focus {
            outline: none;
            border-color: hsl(var(--ring));
            box-shadow: 0 0 0 2px hsl(var(--ring) / 0.2);
        }

        .label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(var(--background))',
                        foreground: 'hsl(var(--foreground))',
                        primary: {
                            DEFAULT: 'hsl(var(--primary))',
                            foreground: 'hsl(var(--primary-foreground))',
                            light: 'hsl(var(--primary-light))',
                            dark: 'hsl(var(--primary-dark))'
                        },
                        secondary: {
                            DEFAULT: 'hsl(var(--secondary))',
                            foreground: 'hsl(var(--secondary-foreground))'
                        },
                        muted: {
                            DEFAULT: 'hsl(var(--muted))',
                            foreground: 'hsl(var(--muted-foreground))'
                        },
                        accent: {
                            DEFAULT: 'hsl(var(--accent))',
                            foreground: 'hsl(var(--accent-foreground))'
                        },
                        card: {
                            DEFAULT: 'hsl(var(--card))',
                            foreground: 'hsl(var(--card-foreground))'
                        },
                        border: 'hsl(var(--border))',
                        input: 'hsl(var(--input))',
                        ring: 'hsl(var(--ring))'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-background text-foreground">

    <!-- Navigation -->
    <nav class="bg-background/95 backdrop-blur-sm border-b border-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <a href="{{ route('website.home') }}" class="flex items-center space-x-2">
                    <i data-lucide="chef-hat" class="h-8 w-8 text-primary"></i>
                    <span class="text-xl font-bold text-foreground">Chef's Kitchen</span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('website.home') }}" class="text-sm font-medium transition-colors hover:text-primary text-primary">Home</a>
                    <a href="{{ route('website.all-recipes') }}" class="text-sm font-medium transition-colors hover:text-primary text-muted-foreground">All Recipes</a>
                    <a href="{{ route('website.about') }}" class="text-sm font-medium transition-colors hover:text-primary text-muted-foreground">About</a>
                    <a href="{{ route('website.contact') }}" class="text-sm font-medium transition-colors hover:text-primary text-muted-foreground">Contact</a>
                </div>
            </div>
        </div>
    </nav>


    @yield('content')


    <!-- Footer -->
    <footer class="bg-primary-dark text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <i data-lucide="chef-hat" class="h-8 w-8 text-white"></i>
                        <span class="text-xl font-bold">Chef's Kitchen</span>
                    </div>
                    <p class="text-gray-300 max-w-md mb-6">
                        Sharing exceptional recipes and culinary expertise with food enthusiasts around the world. 
                        Transform your cooking with our master chef's secret techniques.
                    </p>
                    <div class="flex space-x-4">
                        <i data-lucide="facebook" class="h-6 w-6 text-gray-300 hover:text-white cursor-pointer transition-colors"></i>
                        <i data-lucide="instagram" class="h-6 w-6 text-gray-300 hover:text-white cursor-pointer transition-colors"></i>
                        <i data-lucide="twitter" class="h-6 w-6 text-gray-300 hover:text-white cursor-pointer transition-colors"></i>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{route('website.home')}}" class="text-gray-300 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{route('website.all-recipes')}}" class="text-gray-300 hover:text-white transition-colors">All Recipes</a></li>
                        <li><a href="{{route('website.about')}}" class="text-gray-300 hover:text-white transition-colors">About Chef</a></li>
                        <li><a href="{{route('website.contact')}}" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center space-x-2">
                            <i data-lucide="mail" class="h-4 w-4 text-gray-300"></i>
                            <span class="text-gray-300">chef@kitchen.com</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i data-lucide="phone" class="h-4 w-4 text-gray-300"></i>
                            <span class="text-gray-300">+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i data-lucide="map-pin" class="h-4 w-4 text-gray-300"></i>
                            <span class="text-gray-300">New York, NY</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-8 pt-8 text-center">
                <p class="text-gray-300">
                    © 2025 Chef's Kitchen. All rights reserved. Made by <a href="https://github.com/ibrahimhanyattia" class="text-white hover:text-blue-400 transition-colors">Ibrahim Hany</a>.
                </p>
            </div>
        </div>
    </footer>
    
    <script>

    lucide.createIcons();
        
    // FAQ
    function toggleFaq(id) {
        const content = document.getElementById(`faq-${id}`);
        const icon = document.getElementById(`icon-${id}`);
        
        content.classList.toggle('hidden');
        icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
    }
        
    document.addEventListener('DOMContentLoaded', function () {
            
        // contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We\'ll get back to you soon.');
            this.reset();
        });

        // share functionality
        document.getElementById('share-btn').addEventListener('click', function() {
            if (navigator.share) {
                navigator.share({
                    title: 'Truffle Risotto - Chef\'s Kitchen',
                    text: 'Check out this amazing Truffle Risotto recipe!',
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Recipe link copied to clipboard!');
                });
            }
        });

    });
    </script>
</body>
</html>
