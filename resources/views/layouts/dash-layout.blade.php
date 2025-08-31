<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef's Kitchen - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        :root {
            --background: 0 0% 100%;
            --foreground: 142 65% 15%;
            --card: 0 0% 100%;
            --card-foreground: 142 65% 15%;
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
        .bg-primary { background-color: hsl(var(--primary)); }
        .bg-primary-dark { background-color: hsl(var(--primary-dark)); }
        .bg-secondary { background-color: hsl(var(--secondary)); }
        .text-foreground { color: hsl(var(--foreground)); }
        .text-primary { color: hsl(var(--primary)); }
        .text-primary-foreground { color: hsl(var(--primary-foreground)); }
        .text-muted-foreground { color: hsl(var(--muted-foreground)); }
        .border-border { border-color: hsl(var(--border)); }
        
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
        
        .btn-primary:hover {
            background-color: hsl(var(--primary-dark));
        }
        
        .btn-outline {
            background-color: hsl(var(--accent));
            color: hsl(var(--foreground));
            border: 1px solid hsl(var(--border));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        
        .btn-outline:hover {
            background-color: hsl(var(--primary-light));
        }
        
        .card {
            background-color: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .input, .textarea, .select {
            background-color: hsl(var(--background));
            border: 1px solid hsl(var(--input));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 0.75rem;
            transition: all 0.2s ease;
            width: 100%;
        }

        .input:focus, .textarea:focus, .select:focus {
            outline: none;
            border-color: hsl(var(--ring));
            box-shadow: 0 0 0 2px hsl(var(--ring) / 0.2);
        }
        
        .label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .sidebar-active {
            background-color: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
        }

        .truncate-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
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
                        secondary: 'hsl(var(--secondary))',
                        muted: {
                            foreground: 'hsl(var(--muted-foreground))'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gray-50">
    
    <!-- Sidebar -->
    <div class="fixed left-0 top-0 w-64 h-screen bg-green-800 text-white border-r border-border flex flex-col">
        <div class="p-6 border-b border-green-900">
            <div class="flex items-center space-x-3">
                <i data-lucide="chef-hat" class="h-8 w-8"></i>
                <span class="text-xl font-bold">Dashboard</span>
            </div>
        </div>
        
        <nav class="flex-grow p-4 overflow-y-auto">
            <ul class="space-y-2">
                <li>
                    <a href="/recipe" class="flex items-center space-x-3 px-4 py-2 rounded-md bg-green-900 hover:bg-green-700 transition-colors">
                        <i data-lucide="book-open" class="h-5 w-5"></i>
                        <span>Recipes</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="p-4 border-t border-green-900">

            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 flex items-center justify-center">
                    <i data-lucide="circle-user-round" class="w-9 h-9 text-green-300"></i>
                </div>
                <div>
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-green-300">admin</p>
                </div>
            </div>

            <ul class="space-y-2">
                <li>
                    <a href="{{route('website.home')}}" class="flex items-center space-x-3 px-4 py-2 rounded-md text-green-200 hover:bg-green-700 transition-colors">
                        <i data-lucide="globe" class="h-5 w-5"></i>
                        <span>View Site</span>
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center space-x-3 px-4 py-2 rounded-md text-green-200 hover:bg-red-800 transition-colors w-full">
                            <i data-lucide="log-out" class="h-5 w-5"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="ml-64 min-h-screen">

        @yield('content')

    </div>

    <script>
        lucide.createIcons();
        
        document.addEventListener('DOMContentLoaded', function () {

        // Image upload
        const uploadBtn = document.getElementById('upload-button');
        const imageInput = document.getElementById('image-input');
        const imagePreview = document.getElementById('image-preview');
        const cameraIcon = document.getElementById('camera-icon');

        if (uploadBtn && imageInput) {
        uploadBtn.addEventListener('click', () => imageInput.click());
        imageInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (file && imagePreview) {
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                if (cameraIcon) cameraIcon.style.display = 'none';
            };
            reader.readAsDataURL(file);
            }
        });
        }

        // Auto-hide success message
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
        setTimeout(() => {
            successMessage.style.transition = 'opacity 0.5s ease-out';
            successMessage.style.opacity = '0';
            setTimeout(() => successMessage.remove(), 500);
        }, 3000); 
        }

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
