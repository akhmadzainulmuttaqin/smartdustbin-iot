<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Models\Device;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function dashboard()
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $pendingAdmins = User::where('role', 'admin')->where('status', 'pending')->count();
        
        // Count staff and devices only for companies with active/registered admin users
        $totalStaff = User::where('role', 'staff')
            ->whereHas('company.users', function ($query) {
                $query->where('role', 'admin');
            })
            ->count();
            
        $totalDevices = Device::whereHas('company.users', function ($query) {
                $query->where('role', 'admin');
            })
            ->count();
            
        $totalTasks = Task::whereHas('company.users', function ($query) {
                $query->where('role', 'admin');
            })
            ->count();

        // Fetch detailed data for stats breakdown, filtered by companies with admins
        $admins = User::where('role', 'admin')->with('company')->get();
        
        $staff = User::where('role', 'staff')
            ->whereHas('company.users', function ($query) {
                $query->where('role', 'admin');
            })
            ->with('company')
            ->get();
            
        $devices = Device::whereHas('company.users', function ($query) {
                $query->where('role', 'admin');
            })
            ->with('company')
            ->get();

        $companies = Company::whereHas('users', function ($query) {
            $query->where('role', 'admin');
        })->withCount([
            'users as admins_count' => function ($query) {
                $query->where('role', 'admin');
            },
            'users as staff_count' => function ($query) {
                $query->where('role', 'staff');
            },
            'devices as devices_count',
            'tasks as tasks_count'
        ])->get();

        return view('super-admin.dashboard', compact(
            'totalAdmins', 
            'pendingAdmins', 
            'totalStaff', 
            'totalDevices', 
            'totalTasks',
            'admins',
            'staff',
            'devices',
            'companies'
        ));
    }

    public function manageAdmins()
    {
        $admins = User::where('role', 'admin')->orderBy('created_at', 'desc')->paginate(10);
        return view('super-admin.admins.index', compact('admins'));
    }

    public function createAdmin()
    {
        return view('super-admin.admins.create', ['companies' => Company::orderBy('name')->get()]);
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'company_id' => 'nullable|exists:companies,id',
            'company_name' => 'required_without:company_id|nullable|string|max:255',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $companyId = $request->input('company_id') ?: Company::create(['name' => $request->input('company_name')])->id;
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
                'status' => 'approved', // Super admin created admins are auto-approved
                'company_id' => $companyId,
            ]);
        });

        return redirect()->route('super-admin.admins.index')->with('success', 'Admin created successfully.');
    }

    public function approveAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->with('error', 'User is not an admin.');
        }

        $user->update(['status' => 'approved']);
        return back()->with('success', 'Admin approved successfully.');
    }

    public function rejectAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->with('error', 'User is not an admin.');
        }

        $user->update(['status' => 'rejected']);
        return back()->with('success', 'Admin rejected successfully.');
    }

    public function deleteAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->with('error', 'User is not an admin.');
        }

        $companyId = $user->company_id;
        $user->delete();

        // Automatically clean up company if no users remain in it
        if ($companyId) {
            $company = Company::find($companyId);
            if ($company && $company->users()->count() === 0) {
                // Delete associated devices to prevent orphaned records
                $company->devices()->delete();
                $company->delete();
            }
        }

        return back()->with('success', 'Admin deleted successfully.');
    }
}
