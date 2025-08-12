<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $query = User::with(['role', 'department']);

        if ($currentUser->role->name == 'admin') {
            if ($request->filled('role')) {
                $query->where('role_id', $request->role);
            }
            if ($request->filled('department')) {
                $query->where('department_id', $request->department);
            }
        } elseif ($currentUser->role->name == 'agent') {
            $query->where('department_id', $currentUser->department_id);
            if ($request->filled('role')) {
                $query->where('role_id', $request->role);
            }
        } else {
            return redirect()->route('dashbord')->with('error', 'Vous n\'avez pas la permission de voir la liste des utilisateurs.');
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->paginate(10);
        if ($currentUser->role->name == 'agent') {
            $roles = Role::where('name', '!=', 'admin')->get(); 
            $departments = Department::where('id', $currentUser->department_id)->get(); 
            // dd('ok');
        } else {
            $roles = Role::all();
            $departments = Department::all();
            // dd($roles, $departments);
        }

        return view('users.index', compact('users', 'roles', 'departments'));
    }

    public function create()
    {
        $currentUser = auth()->user();

        $departments = $currentUser->hasPermission('view_all_departments')
            ? Department::all()
            : Department::where('id', $currentUser->department_id)->get();
        $roles = $currentUser->hasPermission('view_all_roles')
            ? Role::all()
            : Role::where('name', '!=', 'admin')->get();

        return view('users.create', compact('departments', 'roles'));
    }


    public function store(UserRequest $request)
    {
        $currentUser = auth()->user();
        $validated = $request->validated();

        $validated['name'] = $validated['last_name'] . ' ' . $validated['first_name'];
        unset($validated['last_name'], $validated['first_name']);
        $validated['password'] = bcrypt($validated['password']);
        $validated['matricule'] = strtoupper(Str::random(3) . '-' . rand(1000, 9999));
        if ($currentUser->role->name === 'agent') {
            $validated['department_id'] = $currentUser->department_id;
        }
        try {
            User::create($validated);
            return redirect()->route('users.index')->with('status', 'Utilisateur créé avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création de l\'utilisateur.']);
        }
    }


    public function edit(User $user)
    {
        $currentUser = auth()->user();
        $departments = $currentUser->hasPermission('view_all_departments')
            ? Department::all()
            : Department::where('id', $currentUser->department_id)->get();
        $roles = $currentUser->hasPermission('view_all_roles')
            ? Role::all()
            : Role::where('name', '!=', 'admin')->get();

        $name = explode(' ', $user->name);

        $first_name = $name[0];
        $last_name = $name[1] ?? '';

        return view('users.edit', [
            'user' => $user,
            'departments' => $departments,
            'roles' => $roles,
            'first_name' => $first_name,
            'last_name' => $last_name,
        ]);
    }



    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        $validated['name'] = $validated['last_name'] . ' ' . $validated['first_name'];
        unset($validated['last_name'], $validated['first_name']);
        $validated['matricule'] = strtoupper(Str::random(3) . '-' . rand(1000, 9999));

        try {
            $user->update($validated);
            return redirect()->route('users.index')->with('status', 'Utilisateur mis à jour avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour de l\'utilisateur.']);
        }
    }


    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')->with('status', 'Utilisateur supprimé avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression de l\'utilisateur.']);
        }
    }
}
