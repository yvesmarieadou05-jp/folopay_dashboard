<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function __invoke(Request $request)
    {
        $db = DB::connection('folopay');

        // Colonnes que Laravel a le droit de lire
        $schema = collect($db->select("SELECT table_name, column_name, data_type
            FROM information_schema.columns WHERE table_schema = 'public'
            ORDER BY ordinal_position"))->groupBy('table_name');

        $table = $schema->keys()->first(fn ($t) => preg_match('/transactions?$/', $t));
        abort_unless($table, 404, 'Table des transactions introuvable.');

        $colonnes = $schema[$table]->pluck('column_name');
        $textes = $schema[$table]
            ->filter(fn ($c) => in_array($c->data_type, ['text', 'character varying']))
            ->pluck('column_name');
        $moyen = $colonnes->first(fn ($c) => in_array($c,
            ['moyen', 'methode', 'moyen_paiement', 'operateur', 'fournisseur']));
        $statut = $colonnes->contains('statut') ? 'statut' : null;
        $montant = $colonnes->contains('montant') ? 'montant' : null;

        // Les listes déroulantes reprennent les valeurs réellement présentes
        $valeurs = fn ($col) => $col
            ? $db->table($table)->whereNotNull($col)->distinct()->orderBy($col)->pluck($col)
            : collect();

        $requete = $db->table($table);

        if ($request->filled('q') && $textes->isNotEmpty()) {
            $requete->where(function ($r) use ($textes, $request) {
                foreach ($textes as $c) {
                    $r->orWhere($c, 'ilike', '%' . $request->query('q') . '%');
                }
            });
        }
        if ($statut && $request->filled('statut')) {
            $requete->where($statut, $request->query('statut'));
        }
        if ($moyen && $request->filled('moyen')) {
            $requete->where($moyen, $request->query('moyen'));
        }
        if ($montant) {
            match ($request->query('tranche')) {
                'petit' => $requete->where($montant, '<', 100000),
                'moyen' => $requete->whereBetween($montant, [100000, 500000]),
                'grand' => $requete->where($montant, '>', 500000),
                default => null,
            };
        }

        return view('admin.transactions', [
            'nombre' => (clone $requete)->count(),
            'somme' => $montant ? (clone $requete)->sum($montant) : 0,
            'statuts' => $valeurs($statut),
            'moyens' => $valeurs($moyen),
            'colonnes' => $colonnes,
            'transactions' => $requete->select($colonnes->all())
                ->orderByDesc('id')->simplePaginate(10)->withQueryString(),
        ]);
    }
}