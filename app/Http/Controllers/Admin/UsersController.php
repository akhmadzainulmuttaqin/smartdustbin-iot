<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        // Regular Admin can only see and manage Staff members
        $users = User::where('role', 'staff')->orderBy('created_at', 'asc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function show(User $user)
    {
        // Only allow viewing staff details
        if ($user->role !== 'staff') {
            return redirect()->route('admin.users.index')->with('error', 'You do not have permission to do this.');
        }

        // Fetch user's tasks if necessary
        $tasks = $user->assignedTasks()->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.users.show', compact('user', 'tasks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:staff',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'status' => 'approved', // Staff added by admin should be approved immediately
            'phone_number' => $data['phone_number'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        // Log the user creation activity
        ActivityLogger::logUserCreated($data, $user->id);

        return redirect()->route('admin.users.index')->with('success', 'User account created successfully.');
    }

    public function edit(User $user)
    {
        // Prevent editing admins or system admins
        if ($user->role !== 'staff') {
            return redirect()->route('admin.users.index')->with('error', 'You do not have permission to do this.');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $oldData = $user->attributesToArray();
        
        if ($user->role !== 'staff') {
            return redirect()->route('admin.users.index')->with('error', 'You do not have permission to do this.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:staff', // Only staff role allowed here
            'phone_number' => 'nullable|string|max:20',
        ]);

        $user->update($data);

        // Log the user update activity
        ActivityLogger::logUserUpdated($user, $oldData, $data);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting admins or system admins
        if ($user->role !== 'staff') {
            return redirect()->route('admin.users.index')->with('error', 'You do not have permission to do this.');
        }

        // Log the user deletion activity before deleting
        ActivityLogger::logUserDeleted($user);
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
