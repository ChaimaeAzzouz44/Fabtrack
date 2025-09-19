<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Chaine;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChaineController extends Controller
{
    public function index()
    {
        $chaines = Chaine::with(['responsableQLTY', 'chefDeChaine'])->get();

        // Fetch users with specific roles
        $responsablesQLTY = User::whereHas('role', function ($query) {
            $query->where('label', 'Agent qualité');
        })->get();

        $chefsDeChaine = User::whereHas('role', function ($query) {
            $query->where('label', 'Chef de Chaine');
        })->get();

        return view('chaine-management.index', compact('chaines', 'responsablesQLTY', 'chefsDeChaine'));
    }

    public function destroy(Chaine $chaine)
    {
        $chaine->delete();

        return redirect()->route('chaine.index')->with('success', 'Chaine supprimer avec succès.');
    }
    public function update(Request $request, Chaine $chaine)
    {
        $request->validate([
            'Num_chaine' => 'required|integer|unique:chaine,Num_chaine,' . $chaine->id,
            'responsable_QLTY_id' => 'nullable|exists:users,id',
            'chef_de_chaine_id' => 'nullable|exists:users,id',
            'nbr_operateur' => 'nullable|integer|min:1',
        ]);

        //$chaine->update($request->all());
        $chaine->update([
        'Num_chaine' => $request->Num_chaine,
        'responsable_QLTY_id' => $request->responsable_QLTY_id,
        'chef_de_chaine_id' => $request->chef_de_chaine_id,
        'updated_by' => Auth::id(), // 🔹 Enregistre l'utilisateur qui fait la mise à jour
        ]);
        

        return redirect()->route('chaine.index')->with('success', 'Chaine modifié avec succès.');
    }
    public function store(Request $request)
    {
        $request->validate([
            'Num_chaine' => 'required|integer|unique:chaine,Num_chaine',
            'responsable_QLTY_id' => 'nullable|exists:users,id',
            'chef_de_chaine_id' => 'nullable|exists:users,id',
            'nbr_operateur' => 'required|integer|min:1',
        ]);

        $users = User::all(); // Fetch all users for dropdowns
        //Chaine::create($request->all());
        Chaine::create([
        'Num_chaine' => $request->Num_chaine,
        'responsable_QLTY_id' => $request->responsable_QLTY_id,
        'chef_de_chaine_id' => $request->chef_de_chaine_id,
        'nbr_operateur' => $request->nbr_operateur,
        'created_by' => Auth::id(), // Enregistre automatiquement l'utilisateur connecté
    ]);
        return redirect()->route('chaine.index')->with('success', 'Chaine créer succès.');
    }
}
