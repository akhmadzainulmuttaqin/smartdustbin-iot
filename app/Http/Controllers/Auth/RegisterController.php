<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        // Only show companies that have at least one approved admin
        $companies = Company::whereHas('users', function($query) {
            $query->where('role', 'admin')->where('status', 'approved');
        })->get();
        
        return view('auth.register', compact('companies'));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone_number' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:admin,staff'],
            'company_id' => ['required_if:role,staff', 'nullable', 'exists:companies,id'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $companyId = $data['company_id'] ?? null;
        $status = 'approved'; 

        if ($data['role'] === 'admin') {
            $companyId = null;
            $status = 'pending_setup'; 
        }

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone_number' => $data['phone_number'],
            'role' => $data['role'],
            'company_id' => $companyId,
            'status' => $status,
        ]);
    }

    /**
     * The user has been registered. Redirect based on role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        if ($user->status === 'pending_setup') {
            return redirect()->route('company-setup');
        }

        if ($user->status === 'pending') {
            $companyName = $user->company?->name;
            auth()->logout();
            return redirect()->route('waiting-approval')->with('company_name', $companyName);
        }

        if ($user->role === 'system_admin') {
            return redirect()->route('system-admin.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }
        
        return redirect($this->redirectTo);
    }
}
