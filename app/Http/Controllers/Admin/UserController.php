<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends BaseController
{ 
    //  Liste des utilisateurs exclure les admins de la liste clients
    public function index(){
        $users = User::with('roles')
                    ->whereDoesntHave('roles', fn($q) => $q->where('name', 'admin'))
                    ->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }
        // admins() — liste uniquement les admins
    public function admins(){
        $admins = User::with('roles')->role('admin')
                    ->latest()->paginate(10);
        return view('admin.users.admins', compact('admins'));
    }

    //Formulaire de creation
    public function create(){
        $roles = Role::all();
        return view('admin.users.create',compact('roles'));
    }

    //Enregistrement d'un nouvel user
    public function store(Request $request){
        $request->validate([
            'nom' => ['required','string','max:20'],
            'prenoms' => ['required','string','max:25'],
            'email' => ['required','email','unique:users,email'],
            'telephone' => ['required','string','max:10'],
            'role' => ['required','exists:roles,name'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $user = User::create([
            'nom'  => $request->nom,
            'prenoms'  => $request->prenoms,
            'email'  => $request->email,
            'telephone'  =>$request->telephone,
            'password'  => Hash::make(($request->password)),
            'statut'  => 'actif',
        ]);
        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès !');
    }

    //Formulaire d'edition
    public function edit(User $user){
        $roles = Role::all();
        return view('admin.users.edit', compact('user','roles'));

    }

    //Mis a jour
    public function update(Request $request, User $user){
            $request->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telephone' => 'required|string|max:20',
            'role' => 'required|exists:roles,name',
        ]);

        $user->update([
            'nom' => $request->nom,
            'prenoms' => $request->prenoms,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);
        $user->syncRoles([$request->role]);
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès !');
    }

    //Activer ou descativer un statut 
    public function toggleStatus(User $user){
        $user -> statut = $user->statut === 'actif' ? 'inactif' : 'actif';
        $user->save();

         return redirect()->route('admin.users.index')->with('success', 'Statut de l’utilisateur mis à jour !');
    }
    
     // Suppression d'un utilisateur
    public function destroy(User $user){
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
