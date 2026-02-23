<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="MetaTech Solutions accompagne les écoles et PME en Côte d'Ivoire dans leur transformation digitale. Création de logiciels de gestion et sites web sur mesure.">
    <meta name="keywords" content="Digitalisation, Abidjan, Logiciel Scolaire, PME, Côte d'Ivoire, Développement Web">
    
    <meta property="og:title" content="MetaTech Solutions - Digitalisation Ecoles & PME">
    <meta property="og:description" content="Expertise technologique au service de la Côte d'Ivoire. Demandez votre devis gratuit.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:type" content="website">
    <title>MetaTech Solutions | Digitalisation</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'meta-dark': '#0F172A',
                        'meta-indigo': '#6366F1',
                        'meta-emerald': '#10B981',
                    }
                }
            }
        }
    </script>
    <style>
        /* Force le fond sombre même si le navigateur hésite */
        body { background-color: #0F172A !important; color: #E2E8F0 !important; }
    </style>
</head>
<body class="bg-meta-dark text-slate-200 font-sans antialiased">
    
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="py-10 text-center text-slate-500 border-t border-slate-800">
        <p>&copy; 2026 MetaTech Solutions - Abidjan, Côte d'Ivoire.</p>
    </footer>

</body>
</html>