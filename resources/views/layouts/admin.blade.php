<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoloPay — @yield('titre')</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<aside>
    <div class="marque"><img src="{{ asset('images/logo.png') }}" alt=""> FoloPay <span>ADMIN</span></div>
    <a @class(['actif' => request()->is('dashboard')]) href="/dashboard">Vue d’ensemble</a>
    <a @class(['actif' => request()->is('transactions')]) href="/transactions">Transactions</a>
    <form method="POST" action="/logout">
        @csrf
        <button>Se déconnecter</button>
    </form>
</aside>
<main>
    @yield('contenu')
</main>
</body>
</html>