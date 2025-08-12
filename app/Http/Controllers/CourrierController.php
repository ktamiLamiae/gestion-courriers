<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourrierRequest;
use App\Models\Archive;
use App\Models\Conge;
use App\Models\Courrier;
use App\Models\Department;
use App\Models\HistoriqueStatut;
use App\Models\PieceJointe;
use App\Models\Pointage;
use App\Models\Presence;
use App\Models\Status;
use App\Models\User;
use App\Repositories\CourrierRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;


class CourrierController extends Controller
{
    protected $courrierRepository;
    public function __construct(CourrierRepositoryInterface $courrierRepository)
    {
        $this->courrierRepository = $courrierRepository;
    }
    public function index(Request $request)
    {
        $query = Courrier::with(['department', 'status', 'pieceJointe'])
            ->where('statut_id', '!=', 4);
        if ($request->filled('search')) {
            $query->where('reference_number', 'like', '%' . $request->search . '%')
                ->orWhere('titre', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        } elseif (auth()->user()->role->name === 'agent') {
            $query->where('department_id', auth()->user()->department_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Pagination
        $courriers = $query->paginate(10);
        $departments = Department::all();
        session(['from_archives' => false]);
        return view('courriers.index', compact('courriers', 'departments'));
    }


    public function create()
    {
        $currentUser = auth()->user();
        $departments = $currentUser->role->name === 'agent' 
                   ? Department::where('id', $currentUser->department_id)->get() 
                   : Department::all();
        $statuts = Status::all();

        $users = $currentUser->role->name === 'agent'
             ? User::where('department_id', $currentUser->department_id)->get()
             : User::all();

        $type = 'entrant';

        return view('courriers.create', compact('users', 'departments', 'statuts', 'type'));
    }

    public function store(CourrierRequest $request)
    {
        $validatedData = $request->validated();

        try {
            $this->courrierRepository->saveOrUpdate([], $validatedData);

            return redirect()->route('courriers.index')->with('success', 'Courrier envoyé avec succès !');
        } catch (\Exception $e) {
            Log::error('Error during courrier creation: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de l\'enregistrement du courrier.');
        }
    }

    public function edit(Courrier $courrier)
    {
        $currentUser = auth()->user();
        $departments = $currentUser->role->name === 'agent' 
                       ? Department::where('id', $currentUser->department_id)->get() 
                       : Department::all();
    
        $statuts = Status::all();
        $users = $currentUser->role->name === 'agent'
             ? User::where('department_id', $currentUser->department_id)->get()
             : User::all();
        return view('courriers.edit', compact('courrier', 'users', 'statuts', 'departments'));
    }    
    public function update(CourrierRequest $request, Courrier $courrier)
    {
        $validatedData = $request->validated();

        try {
            $this->courrierRepository->saveOrUpdate(['id' => $courrier->id], $validatedData);

            return redirect()->route('courriers.index')->with('success', 'Courrier mis à jour avec succès !');
        } catch (\Exception $e) {
            Log::error('Error during courrier update: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour du courrier.');
        }
    }

    public function show(Courrier $courrier)
    {
        $fromArchives = session('from_archives', false);
        return view('courriers.show', compact('courrier', 'fromArchives'));
    }

    public function destroy(Courrier $courrier)
    {
        try {
            $courrier->delete();

            return redirect()->route('courriers.index')->with('success', 'Courrier supprimé avec succès !');
        } catch (\Exception $e) {
            return back()->with('error', 'Une erreur est survenue lors de la suppression du courrier.');
        }
    }
    public function reactiver($id)
    {
        $courrier = Courrier::findOrFail($id);

        if (!in_array($courrier->statut_id, [4, 5])) {
            return response()->json(['success' => false, 'message' => 'Le statut du courrier ne permet pas de le réactiver.']);
        }

        $updateData = ['statut_id' => 1];
        if ($courrier->statut_id == 5) {
            $updateData['commentaire'] = null;
        }

        $courrier->update($updateData);

        $archive = Archive::where('courrier_id', $courrier->id)->first();
        if ($archive) {
            $archive->delete();
        }

        return response()->json(['success' => true]);
    }

    public function archives()
    {
        session(['from_archives' => true]);
        $courriers = Archive::with('courrier')->paginate(10);
        return view('courriers.archives', compact('courriers'));
    }
    public function report(Request $request)
    {
        $query = Courrier::query();

        if ($request->filled('month')) {
            $month = $request->input('month');
            $year = substr($month, 0, 4);
            $month = substr($month, 5, 2);

            $query->whereYear('date_envoi', $year)
                ->whereMonth('date_envoi', $month)
                ->orWhere(function ($q) use ($year, $month) {
                    $q->whereYear('date_reception', $year)
                        ->whereMonth('date_reception', $month);
                });
        }

        $courriers = $query->get();

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = Pdf::loadView('courriers.report-pdf', compact('courriers'));
            return $pdf->download('rapport_courriers.pdf');
        }

        return view('courriers.report', compact('courriers'));
    }
}
