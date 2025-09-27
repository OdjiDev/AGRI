<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
           
        $users = User::all(); // récupère tous les utilisateurs
        // $user = User::latest()->paginate(10);
        return view('users.index', compact(var_name: 'users'));
      

    }
      public function create()
    {
        return view('users.create');
        
    }

        public function edit(User $user)
    {
        return view('users.edit', compact('users'));

        
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:users',
            'telephone' => 'required|string',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'date_inscription' => 'required|date',
            'statut' => 'required|string',
            'email_verified_at'=> 'timestamp|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['date_inscription'] = now();

        // return User::create($validated);

         User::create($validated);
        return redirect()->route('users.index')->with('success', 'user ajoutée!');
    }
    

  

    public function show($id)
    {
        return User::findOrFail($id);
        //  return redirect()->route('user.show/')->with('success', 'user visione!');
    }

    // public function update(Request $request, $id)
    // {
    //     $user = User::findOrFail($id);
    //     $data = $request->all();

    //     if (isset($data['password'])) {
    //         $data['password'] = Hash::make($data['password']);
    //     }

    //     $user->update($data);
    //     return $user;
    // }




     public function update(Request $request, int $id)
    {
         $user= User::findOrFail($id);
       
        $validated = $request->validate([
             'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:users',
            'telephone' => 'required|string',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'date_inscription' => 'required|date',
            'statut' => 'required|string',
            'email_verified_at'=> 'timestamp|date',
            
        ]);
          $validated['password'] = Hash::make($validated['password']);
        $validated['date_inscription'] = now();
        try {
            DB::transaction(function () use ($request, $user){
               
                               
                $user->nom = $request->nom;
                $user->prenom = $request->prenom;
                $user->email = $request->email;
                $user->telephone = $request->telephone;
                $user->password = $request->password;
                $user->role = $request->role;
                $user->date_inscription = $request->date_inscription;
                $user->statut = $request->statut;
                $user->email_verified_at = $request->email_verified_at;
                $user->save();
            });
        }catch (\Exception $exception){
            // Back to form with errors
            return redirect('/user/edit/'.$id)
                ->withErrors($exception->getMessage())->withInput();
        }
        return redirect('/user')->with('success', 'A user Updated Successfully.');

    }


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé']);
    }
}
