<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoloPay — Connexion</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main class="carte">
    <img class="logo" src="{{ asset('images/logo.png') }}" alt="Logo FoloPay">
    <h1>Connexion administrateur <span class="badge">ADMIN</span></h1>
    <p class="sous-titre">Accédez à votre espace de supervision.</p>

    @error('email')
        <p class="erreur">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Adresse email professionnelle</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Mot de passe</label>
        <div class="mdp">
            <input id="password" type="password" name="password" required>
            <button type="button" id="voir">Voir</button>
        </div>

        <label class="memoriser">
            <input type="checkbox" name="remember"> Se souvenir de cet appareil (12 heures)
        </label>

        <button type="submit" class="valider">Se connecter</button>
    </form>
</main>
<script>
    // Montre ou cache le mot de passe
    const champ = document.getElementById('password');
    const voir = document.getElementById('voir');
    voir.addEventListener('click', () => {
        champ.type = champ.type === 'password' ? 'text' : 'password';
        voir.textContent = champ.type === 'password' ? 'Voir' : 'Cacher';
    });
</script>
</body>
</html>