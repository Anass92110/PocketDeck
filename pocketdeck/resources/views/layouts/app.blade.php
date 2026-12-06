<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') - Le Bestiaire</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <nav>
            <span class="logo">Le Bestiaire</span>
            <a href="/">Accueil</a>
            <a href="/creatures">Créatures</a>
            <a href="/creatures/create">Ajouter</a>
        </nav>
    </header>

    <main>
        @yield('contenu')
    </main>

    <footer class="pied">BTS SIO SLAM - TP Laravel</footer>
</body>
</html>