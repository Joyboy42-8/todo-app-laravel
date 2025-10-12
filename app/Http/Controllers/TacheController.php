<?php

namespace App\Http\Controllers;

use App\Http\Requests\TacheRequest;
use App\Models\Tache;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
        $query = Tache::query()->where("statut", "todo");

        if ($search = $request->input('search')) {
            $query->where('titre', 'like', "%{$search}%");
        }

        $taches = $query->latest()->paginate(10);

        return view("taches.index", compact("taches"));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("taches.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TacheRequest $request)
    {
        Tache::create($request->validated());

        return redirect()->route("taches.index")->with("success", "Tache ajoutée avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(Tache $tache)
    {
        return view("taches.show", compact("tache"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tache $tache)
    {
        return view("taches.edit", compact("tache"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TacheRequest $request, Tache $tache)
    {
        $tache->update($request->validated());

        return redirect()->route('taches.index')->with('success', 'Tâche modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tache $tache)
    {
        $tache->delete();

        return redirect()->route("taches.index")->with("success", "Tache supprimée avec succès !");
    }

    public function stats() {
        $priorite = [
            "prioriteBasse" => Tache::where("priorite", "basse")->where("statut", "todo")->count(),
            "prioriteMoyenne" => Tache::where("priorite", "moyenne")->where("statut", "todo")->count(),
            "prioriteHaute" => Tache::where("priorite", "haute")->where("statut", "todo")->count(),
        ];

        $stats = [
            "tachesTodo" => Tache::where("statut", "todo")->count(),
            "tachesTermines" => Tache::where("statut", "done")->count(),
            "tachesSupprimes" => Tache::onlyTrashed()->count(),
        ];

        $total = Tache::count();

        $tachesParJour = Tache::selectRaw("Date(created_at) as date, COUNT(*) as total")->groupBy("date")->orderBy("date")->pluck("total", "date");

        return view("taches.stats", compact("stats", "priorite", "tachesParJour", "total"));
    }

    public function done(Tache $tache) {
        $tache->update(["statut" => "done"]);

        return redirect()->route("taches.index")->with("success", "Tache terminée avec succès !");
    }

    public function archives() {
        $taches = Tache::onlyTrashed()->paginate(10);

        return view("taches.archives", compact("taches"));
    }

    public function restore(int $id) {
        $tache = Tache::onlyTrashed()->findOrFail($id);
        $tache->restore();

        return redirect()->route("taches.index")->with("success", "Tache restaurée avec succès !");
    }

    public function delete(int $id) {
        $tache = Tache::onlyTrashed()->findOrFail($id);
        $tache->forceDelete();

        return redirect()->route("taches.corbeille")->with("success", "Tache supprimée définitivement !");
    }
}
