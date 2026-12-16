<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    //
    public function create(){
        return view('auth.register');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:8|confirmed',
            'role'=>'required|in:merchant,customer',

            'company_name'=>'nullable|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',

            'description' => 'nullable|string',
        ]);

        $user = DB::transaction(function()use ($validated){
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);

            if ($user->role === 'merchant') {

                $user->merchant()->create([
                    'company_name' => $validated['company_name'],
                    'address' => $validated['address'],
                    'phone' => $validated['phone'],
                    'description' => $validated['description'] ?? null,
                ]);

            } else {

                $user->customer()->create([
                    'company_name' => $validated['company_name'],
                    'address' => $validated['address'],
                    'phone' => $validated['phone'],
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil!');
    }
}
