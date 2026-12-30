<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $db = DB::connection('folopay');

        // Colonnes que Laravel a le droit de lire, rangées par table
        $schema = collect($db->select("SELECT table_name, column_name, data_type
            FROM information_schema.columns WHERE table_schema = 'public'
            ORDER BY ordinal_position"))->groupBy('table_name');

        // Retrouve une table d'après la fin de son nom
        $trouver = fn ($motif) => $schema->keys()
            ->first(fn ($t) => preg_match($motif, $t) && ! str_contains($t, 'membre'));
        $users = $trouver('/utilisateurs?$/');
        $tontines = $trouver('/tontines?$/');
        $tx = $trouver('/transactions?$/');

        $cols = fn ($t) => $t ? $schema[$t]->pluck('column_name') : collect();
        // Première colonne de type date (on ignore la dernière connexion)
        $date = fn ($t) => $t ? $schema[$t]->first(fn ($c) => str_starts_with($c->data_type, 'timestamp')
            && $c->column_name !== 'last_login')?->column_name : null;

        // Total par mois sur 12 mois. Les noms viennent de la base, pas du visiteur.
        $parMois = function ($t, $calcul) use ($db, $date) {
            if (! $t || ! ($d = $date($t))) return collect();
            return $db->table($t)
                ->selectRaw("to_char(\"$d\", 'YYYY-MM') AS nom, $calcul AS total")
                ->where($d, '>=', now()->subMonths(11)->startOfMonth())
                ->groupBy('nom')->orderBy('nom')->pluck('total', 'nom');
        };

        $montant = $cols($tx)->contains('montant');
        $moyen = $cols($tx)->first(fn ($c) => in_array($c,
            ['moyen', 'methode', 'moyen_paiement', 'operateur', 'fournisseur']));
        $colonnes = $cols($tx)->take(7);

        return view('admin.dashboard', [
            'cartes' => [
                'Utilisateurs' => $users ? $db->table($users)->count() : '—',
                'Tontines' => $tontines ? $db->table($tontines)->count() : '—',
                'Transactions' => $tx ? $db->table($tx)->count() : '—',
                'Montant total (tous statuts)' => $montant
                    ? number_format($db->table($tx)->sum('montant'), 0, ',', ' ') . ' FCFA' : '—',
            ],
            'graphiques' => [
                'Montants par mois' => $parMois($montant ? $tx : null, 'sum(montant)'),
                'Moyens de paiement' => $moyen
                    ? $db->table($tx)->selectRaw("\"$moyen\" AS nom, count(*) AS total")
                        ->groupBy('nom')->pluck('total', 'nom')
                    : collect(),
                'Inscriptions par mois' => $parMois($users, 'count(*)'),
            ],
            'colonnes' => $colonnes,
            'transactions' => $tx
                ? $db->table($tx)->select($colonnes->all())->orderByDesc('id')->limit(8)->get()
                : collect(),
        ]);
    }
}