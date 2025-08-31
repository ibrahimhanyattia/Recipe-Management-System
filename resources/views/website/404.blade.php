<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Chef's Kitchen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        :root {
            --background: 0 0% 100%;
            --foreground: 142 65% 15%;
            --primary: 142 76% 36%;
            --primary-foreground: 0 0% 98%;
            --primary-light: 142 76% 50%;
            --primary-dark: 142 76% 25%;
            --muted-foreground: 142 30% 45%;
            --border: 142 20% 88%;
        }
        
        .bg-background { background-color: hsl(var(--background)); }
        .text-foreground { color: hsl(var(--foreground)); }
        .text-primary { color: hsl(var(--primary)); }
        .text-primary-foreground { color: hsl(var(--primary-foreground)); }
        .text-muted-foreground { color: hsl(var(--muted-foreground)); }
        .border-border { border-color: hsl(var(--border)); }
        
        .btn-primary {
            background-color: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            border-radius: 0.375rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background-color: hsl(var(--primary-light));
            transform: translateY(-1px);
        }
        
        .btn-outline {
            background-color: transparent;
            color: hsl(var(--foreground));
            border: 1px solid hsl(var(--border));
            border-radius: 0.375rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-outline:hover {
            background-color: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            transform: translateY(-1px);
        }

        .bg-primary\/10 {
            background-color: hsl(var(--primary) / 0.1);
        }
    </style>
</head>
<body class="min-h-screen bg-background text-foreground">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md mx-auto text-center px-4">

            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-32 h-32 bg-primary/10 rounded-full mb-6">
                    <i data-lucide="utensils-crossed" class="h-16 w-16 text-primary"></i>
                </div>
                <h1 class="text-8xl font-bold text-primary mb-2">404</h1>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-foreground mb-4">Oops! Page Not Found</h2>
                <p class="text-muted-foreground text-lg mb-6">
                    The page you're looking for seems to have been eaten! 
                    Let's get you back to cooking something delicious.
                </p>
            </div>

            <div class="space-y-4">
                <a href="{{ route('website.home') }}" class="btn-primary w-full space-x-2">
                    <i data-lucide="home" class="h-5 w-5"></i>
                    <span>Back to Home</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>