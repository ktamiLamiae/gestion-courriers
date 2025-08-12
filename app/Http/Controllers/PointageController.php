<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Department;
use App\Models\Pointage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PointageController extends Controller
{
    public function gestionPresences(Request $request)
    {
        $query = User::where('role_id', 2)->with('department');
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $employees = $query->paginate(10);
        $departments = Department::all();

        return view('pointages.gestion-presences', compact('employees', 'departments'));
    }

    public function storePointage(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:presence,absence,conge',
            'heure_entree' => 'nullable|date_format:H:i|required_if:type,presence',
            'heure_sortie' => 'nullable|date_format:H:i|required_if:type,presence',
            'motif' => 'nullable|string',
        ]);

        $pointage = Pointage::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'date' => $request->date,
            ],
            [
                'type_pointage' => $request->type,
                'heure_arrivee' => $request->type === 'presence' ? $request->heure_entree : null,
                'heure_depart' => $request->type === 'presence' ? $request->heure_sortie : null,
            ]
        );

        if ($request->type === 'conge') {
            Conge::updateOrCreate(
                [
                    'user_id' => $request->user_id,
                    'date_debut' => $request->date,
                ],
                [
                    'type_conge' => null,
                    'statut' => 'en_attente',
                    'date_fin' => null,
                    'nb_jours' =>  0,
                    'statut' => null
                ]
            );            
        }
        return response()->json([
            'success' => true,
            'message' => $pointage->wasRecentlyCreated
                ? 'Pointage enregistré avec succès!'
                : 'Pointage mis à jour avec succès!'
        ]);
    }
    public function conges(Request $request)
    {
        $query = Conge::with('user')
        // ->whereHas('user', function ($q) {
        //     $q->where('role_id', 3);
        // })
        ;
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('user', function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('matricule', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('department') && $request->input('department') != '') {
            $departmentId = $request->input('department');
            $query->whereHas('user', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        $conges = $query->paginate(10);
        $departments = Department::all();

        return view('pointages.conges', compact('conges', 'departments'));
    }

    public function editConge(Conge $conge)
    {
        $users = User::where('role_id', 2)->get();
        $departments = Department::all();
        return view('pointages.edit-conge', compact('conge', 'users', 'departments'));
    }

    public function updateConge(Request $request, $id)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:start_date',
            'motif' => 'nullable|string|max:255',
            'type_conge' => 'required|in:conge,conge_maladie,conge_maternite,conge_paternite',
        ]);
        $conge = Conge::findOrFail($id);
        $nb_days = Carbon::parse($request->date_debut)->diffInDays(Carbon::parse($request->date_fin));
        $conge->update([
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'motif' => $request->motif,
            'type_conge' => $request->type_conge,
            'nb_jours' => $nb_days,
        ]);

        return redirect()->route('conges.conges')->with('success', 'Le congé a été mis à jour avec succès.');
    }
}
