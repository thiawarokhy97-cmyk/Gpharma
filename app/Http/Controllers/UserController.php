<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = user::all();
        return view('users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

    'name'=>'required',
    'email'=>'required|email|unique:users',
    'password'=>'required|confirmed|min:8',
    'role'=>'required',
    'statut'=>'required'

    ]);


    $user = User::create([

    'name'=>$request->name,

    'email'=>$request->email,

    'password'=>Hash::make($request->password),

    'statut'=>$request->statut

    ]);
    // Attribution du rôle Spatie

    $user->assignRole($request->role);

    return redirect()
    ->route('users.index')
    ->with('success','Utilisateur créé avec succès');
    
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = user::find($id);
        return view('users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $request->validate([

            'name'=>'required',
            'email'=>'required|email|unique:users,email,'.$id,
            'role'=>'required',
            'statut'=>'required'

        ]);

        $user = User::find($id);
        $user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'statut'=>$request->statut
        ]);

        // Mise à jour du rôle Spatie
        $user->syncRoles($request->role);

        return redirect()
        ->route('users.index')
        ->with('success','Utilisateur mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function statut(User $user)
    {
        $user->statut = !$user->statut;
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Statut de l\'utilisateur mis à jour avec succès.');
    }

    
    public function profile(){
        $user = auth()->user();
        return view('users.profile',compact('user'));

    }
    // Mettre à jour le profil de l'utilisateur
    public function updateProfile(Request $request){
        $user = auth()->user();
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email,'.$user->id
        ]);

        $user->update([
            'name'=>$request->name,
            'email'=>$request->email
        ]);

        return redirect()->route('users.profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }

     // Changer le mot de passe
    public function updatePassword(Request $request){
        
        $user = auth()->user();
        $request->validate([
            'current_password'=>'required',
            'new_password'=>'required|confirmed|min:8'
        ]);

        if(!Hash::check($request->current_password,$user->password)){
            return redirect()->back()->withErrors(['current_password'=>'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password'=>Hash::make($request->new_password)
        ]);

        return redirect()->route('users.profile')
            ->with('success', 'Mot de passe mis à jour avec succès.');
    }
    // Changer la photo
    public function updatePhoto(Request $request){
        
        $user = auth()->user();
        $request->validate([
            'photo'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if($request->hasFile('photo')){
            $file = $request->file('photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'),$filename);
            $user->photo = $filename;
            $user->save();
        }

        return redirect()->route('users.profile')
            ->with('success', 'Photo de profil mise à jour avec succès.');
    }

}
