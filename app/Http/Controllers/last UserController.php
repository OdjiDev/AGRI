<?php

namespace App\Http\Controllers;



use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $users =User::with(['agriculteur','acheteur','livreur'])->get();
    //     return response()->json($users);
    // }


// public function index()
// {
//     $users = User::with(['agriculteur', 'acheteur', 'livreur'])->get();
//     return view('users.index', compact('users'));
// }

// public function index()
// {
//     $users = User::all();
//     return view('users.index', compact('users'));
// }

    // public function index()
    // {

    //     $users = User::all(); // récupère tous les utilisateurs
    //     // $user = User::latest()->paginate(10);
    //     return view('users.index', compact('users'));


    // }

    /**
     * Show the form for creating a new resource.
     */





    // Applique le middleware 'role:administrateur' à toutes les méthodes
    // Cela signifie que seul un administrateur peut accéder à ces actions
    public function __construct()
    {
     // Commenter cette ligne pour désactiver le middleware
    // $this->middleware('role:administrateur');
    }

    /**
     * Display a listing of the resource.
     * Affiche la liste de tous les utilisateurs.
     */
    public function index()
    {
        $users = User::all(); // Récupère tous les utilisateurs
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     * Affiche le formulaire de création d'un nouvel utilisateur.
     */
    public function create()
    {
        $roles = Role::all(); // Récupère tous les rôles pour le formulaire
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     * Enregistre un nouvel utilisateur dans la base de données.
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|exists:roles,name', // Le rôle doit exister dans la table 'roles'
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assigner le rôle à l'utilisateur
        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Display the specified resource.
     * Affiche les détails d'un utilisateur spécifique.
     */
    public function show(User $user) // Utilisation de l'injection de modèle pour récupérer l'utilisateur
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     * Affiche le formulaire de modification d'un utilisateur.
     */
    public function edit(User $user) // Utilisation de l'injection de modèle
    {
        $roles = Role::all(); // Récupère tous les rôles pour le formulaire
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     * Met à jour un utilisateur existant dans la base de données.
     */
    public function update(Request $request, User $user) // Utilisation de l'injection de modèle
    {
        // Validation des données du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id), // Ignore l'e-mail actuel de l'utilisateur lors de la mise à jour
            ],
            'password' => 'nullable|string|min:8|confirmed', // Le mot de passe est optionnel lors de la modification
            'role' => 'required|string|exists:roles,name',
        ]);

        // Mise à jour des informations de l'utilisateur
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password, // Met à jour le mot de passe si fourni
        ]);

        // Synchroniser les rôles de l'utilisateur
        // Cela retire les anciens rôles et assigne le nouveau
        $user->syncRoles($request->role);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     * Supprime un utilisateur de la base de données.
     */
    public function destroy(User $user) // Utilisation de l'injection de modèle
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès !');
    }
}