@extends('layouts.admin')
@section('titre', 'Vue d’ensemble')

@section('contenu')
    <h1>Bonjour, {{ auth()->user()->name }} 👋</h1>
    <p class="gris">Voici l’activité de FoloPay.</p>

    <section class="grille">
        @foreach ($cartes as $nom => $valeur)
            <div class="bloc">{{ $nom }}<strong>{{ $valeur }}</strong></div>
        @endforeach
    </section>

    <section class="grille large">
        @foreach ($graphiques as $titre => $donnees)
            <div class="bloc">
                <h2>{{ $titre }}</h2>
                @forelse ($donnees as $nom => $total)
                    <div class="ligne">
                        <span>{{ $nom }}</span>
                        {{-- la barre est proportionnelle à la plus grande valeur --}}
                        <progress max="{{ max($donnees->max(), 1) }}" value="{{ $total }}"></progress>
                        <b>{{ number_format($total, 0, ',', ' ') }}</b>
                    </div>
                @empty
                    <p class="gris">Aucune donnée pour le moment.</p>
                @endforelse
            </div>
        @endforeach
    </section>

    <section class="bloc tableau">
        <h2>Dernières transactions</h2>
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
                <tr><td colspan="7">Aucune transaction pour le moment.</td></tr>
            @endforelse
        </table>
    </section>
@endsection