<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeCourrierController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();

        // Initialize the query with department-specific condition
        $query = Courrier::with(['department', 'status'])
            ->where('department_id', $currentUser->department_id);

        if ($request->filled('search')) {
            $query->where('reference_number', 'like', '%' . $request->search . '%')
                ->orWhere('titre', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $type = $request->type;
            if ($type === 'entrant') {
                $query->where('type', 'entrant');
            } elseif ($type === 'sortant') {
                $query->where('type', 'sortant');
            }
        }

        $courriers = $query->paginate(10);

        return view('employe.courriers.index', compact('courriers'));
    }


    public function show(Courrier $courrier)
    {
        $currentUser = auth()->user();

        if ($courrier->department_id !== $currentUser->department_id) {
            return redirect()->route('employe.courriers.index')->with('error', 'Accès refusé.');
        }

        return view('employe.courriers.show', compact('courrier'));
    }
}
