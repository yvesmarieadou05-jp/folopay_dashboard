@extends('layouts.admin')
@section('titre', 'Transactions')

@section('contenu')
    <link rel="stylesheet" href="{{ asset('css/transactions.css') }}">
    <h1>Gestion des transactions</h1>
    <p class="gris">{{ $nombre }} transaction(s), {{ number_format($somme, 0, ',', ' ') }} FCFA (selon les filtres)</p>

    <form class="filtres" method="GET" action="/transactions">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher">
        <select name="tranche">
            <option value="">Tous les montants</option>
            <option value="petit" @selected(request('tranche') === 'petit')>&lt; 100 000 FCFA</option>
            <option value="moyen" @selected(request('tranche') === 'moyen')>100 000 à 500 000 FCFA</option>
            <option value="grand" @selected(request('tranche') === 'grand')>&gt; 500 000 FCFA</option>
        </select>
        <select name="moyen">
            <option value="">Tous les moyens</option>
            @foreach ($moyens as $m)
                <option value="{{ $m }}" @selected(request('moyen') === $m)>{{ $m }}</option>
            @endforeach
        </select>
        <select name="statut">
            <option value="">Tous les statuts</option>
            @foreach ($statuts as $s)
                <option value="{{ $s }}" @selected(request('statut') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button>Filtrer</button>
        <a href="/transactions">Réinitialiser</a>
    </form>

    <section class="bloc tableau">
        <table>
            <tr>
                @foreach ($colonnes as $c)
                    <th>{{ ucfirst(str_replace('_', ' ', $c)) }}</th>
                @endforeach
            </tr>
            @forelse ($transactions as $t)
                <tr>
                    @foreach ($colonnes as $c)
                        <td>{{ $t->$c }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ $colonnes->count() }}">Aucune transaction trouvée.</td></tr>
            @endforelse
        </table>
        <p class="pages">
            @if ($transactions->previousPageUrl()) <a href="{{ $transactions->previousPageUrl() }}">← Précédent</a> @endif
            @if ($transactions->nextPageUrl()) <a href="{{ $transactions->nextPageUrl() }}">Suivant →</a> @endif
        </p>
    </section>
@endsection