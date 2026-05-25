<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\Bureau;
use App\Models\Departement;
use App\Models\Region;
use App\Models\tarif_zone;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\coli;
use Illuminate\Support\Facades\DB;

class BureauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //Lister des bureaux
    public function index()
    {
        $bureaux = Bureau::orderBy('created_at','desc')->paginate(10);

        return view('directeur.bureaux.index',compact('bureaux'));
    }

    /**
     * Show the form for creating a new resource.
     */
    //Formulaire de creation d'un nouveau bureau
    public function create()
    {
        $tarifZones = tarif_zone::orderBy('nomZone')->get();
        $regions = Region::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();

        return view('directeur.bureaux.create',compact(
            'tarifZones',
            'regions',
            'departements',
            ));
    }

    /**
     * Store a newly created resource in storage.
     */
    //Enregistrement d'un nouveau bureau
    public function store(Request $request)
    {
        $request->merge(['actif' => $request->has('actif') ? 1 : 0,]);

        $validated = $request->validate([
            'nom'=>'required | string | max:225',
            'region_id'=>'required |exists:regions,id',
            'adresse'=>'required | string | max:225',
            'departement_id'=>'required |exists:departements,id',
            'codeInterne'=>'required | string | max:50 | unique:bureaux,codeInterne',
            'tarif_zone_id'=>'nullable | exists:tarif_zones,id',
            'actif'=>'required | boolean',
        ]);

        Bureau::create([
            'nom' => $validated['nom'],
            'adresse' => $validated['adresse'],
            'codeInterne'=> $validated['codeInterne'],
            'actif' => $validated['actif'],
            'tarif_zone_id' => $validated['tarif_zone_id'] ?? null,
            'departement_id' => $validated['departement_id'],
        ]);

        return redirect()->route('directeur.bureaux.index')->with('success','Bureau créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bureau $bureau)
{
    // Période : 12 derniers mois
    $debut = now()->subMonths(11)->startOfMonth();
    $fin   = now()->endOfMonth();

    // Récupérer les colis du bureau groupés par mois
    $stats = coli::where('bureau_origine_id', $bureau->id)
        ->whereBetween('created_at', [$debut, $fin])
       ->selectRaw('strftime("%Y-%m", created_at) as mois, COUNT(*) as total')
        ->groupBy('mois')
        ->orderBy('mois')
        ->pluck('total', 'mois');   // ['2026-01' => 12, '2026-03' => 5, ...]

    // Construire les 12 mois continus + valeurs (0 si aucun colis)
    $labelsMois   = [];
    $valeursColis = [];

    $periode = new \DatePeriod(
        $debut,
        new \DateInterval('P1M'),
        $fin->copy()->addMonth()->startOfMonth()
    );

    foreach ($periode as $date) {
        $cle   = $date->format('Y-m');
        $label = $date->format('m/Y'); // ex: "01/2026"

        $labelsMois[]   = $label;
        $valeursColis[] = $stats[$cle] ?? 0;
    }


    return view('directeur.bureaux.show', compact(
        'bureau',
        'labelsMois',
        'valeursColis'
    ));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bureau $bureau)
    {
        $tarifZones = tarif_zone::orderBy('nomZone')->get();
        $regions = Region::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();

    return view('directeur.bureaux.edit', compact(
        'bureau',
        'tarifZones',
        'regions',
        'departements',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bureau $bureau)
    {
        $request->merge(['actif' => $request->has('actif') ? 1 : 0,]);

        $validated = $request->validate([
        'nom'          => 'required|string|max:255',
        'region_id'        => 'required|exists:regions,id',
        'adresse'      => 'required|string|max:255',
        'departement_id'  => 'required|exists:departements,id',
        'codeInterne'  => 'required|string|max:50|unique:bureaux,codeInterne,' . $bureau->id,
        'actif'        => 'required|boolean',
        'tarif_zone_id'=> 'nullable|exists:tarif_zones,id',
    ]);

    $bureau->update([
            'nom' => $validated['nom'],
            'adresse'        => $validated['adresse'],
            'codeInterne'    => $validated['codeInterne'],
            'actif'          => $validated['actif'],
            'tarif_zone_id'  => $validated['tarif_zone_id'] ?? null,
            'departement_id' => $validated['departement_id'],
    ]);

    return redirect()->route('directeur.bureaux.index')->with('success', 'Bureau mis à jour avec succès.');//redirection vers la page index avec message de succes
    }

    /**
     * Supression de bureau
     */
    public function destroy(Bureau $bureau)
    {
        $bureau->delete();

        return redirect()->route('directeur.bureaux.index')->with('success','Bureau supprimé avec succès.');//redirection vers la page index avec message de succes
    }
}
