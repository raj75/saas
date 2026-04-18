<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    protected function ensureAdmin()
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Only shop owners can manage staff.');
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $users = User::where('shop_id', Auth::user()->shop_id)
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('users'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('staff.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:staff,admin'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'shop_id' => Auth::user()->shop_id,
            'role' => $request->role,
            'password' => Hash::make($request->password ?? Str::random(12)),
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff member created successfully.');
    }

    public function edit($id)
    {
        $this->ensureAdmin();

        $user = User::where('shop_id', Auth::user()->shop_id)->findOrFail($id);

        return view('staff.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $user = User::where('shop_id', Auth::user()->shop_id)->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:staff,admin'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff profile updated successfully.');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        $user = User::where('shop_id', Auth::user()->shop_id)->findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('staff.index')->with('error', 'You cannot remove yourself from the team.');
        }

        $user->delete();

        return redirect()->route('staff.index')->with('success', 'Staff member removed successfully.');
    }
}
