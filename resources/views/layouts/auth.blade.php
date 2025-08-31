<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef's Kitchen - Admin @yield('title', 'Authentication')</title>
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
        .bg-muted { background-color: hsl(var(--muted)); }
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
            width: 100%;
        }
        
        .btn-primary:hover {
            background-color: hsl(var(--primary-light));
        }
        
        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .card {
            background-color: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .input {
            background-color: hsl(var(--background));
            border: 1px solid hsl(var(--input));
            border-radius: calc(var(--radius) - 2px);
            padding: 0.5rem 0.75rem;
            transition: all 0.2s ease;
            width: 100%;
        }
        
        .input:focus {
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
                        muted: {
                            foreground: 'hsl(var(--muted-foreground))'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">

    <div class="text-center mb-8">
            <a href="home.html" class="inline-flex items-center space-x-2">
                <i data-lucide="chef-hat" class="h-12 w-12 text-primary"></i>
                <span class="text-2xl font-bold text-foreground">Chef's Kitchen</span>
            </a>
        </div>

        @yield('content')

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
