<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentification')</title>

    <!-- Tailwind (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <!-- Custom Theme Colors -->
    <style>
        :root {
            --primary: #2563eb; /* Bleu Tailwind */
        }
        .bg-primary { background-color: var(--primary); }
        .text-primary { color: var(--primary); }
        .border-primary { border-color: var(--primary); }
        .focus\:border-primary:focus { border-color: var(--primary); }
        .focus\:ring-primary:focus { box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.4); }
    </style>
</head>

<body class="h-full bg-gray-100 dark:bg-gray-900">

    <!-- Page Content -->
    <main class="min-h-screen flex items-center justify-center px-4 py-6">
        @yield('content')
    </main>

</body>
</html>
