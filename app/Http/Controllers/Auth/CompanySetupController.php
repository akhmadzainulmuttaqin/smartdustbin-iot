<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanySetupController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the company setup form.
     */
    public function show()
    {
        $user = auth()->user();
        if ($user->role !== 'admin' || !($user->status === 'pending_setup' || ($user->status === 'approved' && !$user->company_id))) {
            return redirect('/');
        }
        return view('auth.company-setup');
    }

    /**
     * Store the company setup details and logout the user to wait for admin approval.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' || !($user->status === 'pending_setup' || ($user->status === 'approved' && !$user->company_id))) {
            return redirect('/');
        }

        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'registration_number' => ['required', 'string', 'max:50'],
            'company_address' => ['required', 'string', 'max:500'],
            'company_phone' => ['required', 'string', 'max:20'],
            'company_email' => ['required', 'string', 'email', 'max:255'],
            'ssm_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'business_license' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'tax_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $ssmPath = $request->file('ssm_certificate')->store('company_documents', 'public');
        
        $licensePath = null;
        if ($request->hasFile('business_license')) {
            $licensePath = $request->file('business_license')->store('company_documents', 'public');
        }

        $taxPath = null;
        if ($request->hasFile('tax_document')) {
            $taxPath = $request->file('tax_document')->store('company_documents', 'public');
        }

        $company = Company::create([
            'name' => $request->company_name,
            'registration_number' => $request->registration_number,
            'address' => $request->company_address,
            'phone' => $request->company_phone,
            'email' => $request->company_email,
            'ssm_certificate_path' => $ssmPath,
            'business_license_path' => $licensePath,
            'tax_document_path' => $taxPath,
        ]);

        $user->update([
            'company_id' => $company->id,
            'status' => $user->status === 'approved' ? 'approved' : 'pending',
        ]);

        if ($user->status === 'approved') {
            return redirect()->route('admin.dashboard')->with('success', 'Company setup completed. You can now add locations, devices and staff.');
        }
        auth()->logout();

        return redirect()->route('waiting-approval')->with('company_name', $company->name);
    }
}
