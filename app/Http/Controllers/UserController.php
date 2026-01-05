<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserController extends Controller
{

    public function __construct()
    {
        
    }
       /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users  = User::orderBy('created_at', 'desc')->paginate(10);
        return view('user.index', ['users' => $users ]);
    }
    public function dashboard()
    {
        return view('user.dashboard', ['users' => User::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'title' => 'required|string|max:255',
        //     'body' => 'required|string',
        // ]);

        $User=new User();
        $User->name=$request->name;
        $User->email=$request->email;
        $User->password=$request->password;
        $User->save();
        return redirect()->route("users.dashboard");
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user =User::find($user->id);
        return $user;
    }
    public function getUser($id)
    {
        $user =User::find($id);
        return $user;
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit($id)
{
    $user = User::find($id);

    if (!$user) {
        return redirect()->route('users.dashboard')
            ->with('error', 'User not found');
    }

    return view('user.edit', compact('user'));
}

    /**
     * Update the specified resource in  storage.
     */
    public function update(Request $request, User $User)
    {
        $User->title=$request->title;
        $User->body=$request->body;
        $User->save();
        return redirect()->route("users.dashboard");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route("users.dashboard");
    }
    public function destroyAll()
    {
        User::truncate();
        return redirect()->route("users.dashboard");
    }
    public function trashed()
    {
        $trashedUsers = User::onlyTrashed()->get();
        return view('user.trash', ['user' => $trashedUsers]);
    }
    public function restore($id)
    {
        User::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route("users.trashed");
    }
    public function forceDestroy($id)
    {
        User::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect()->route("users.trashed");
    }
    
}
