<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    public function dashboard()
    {
        return view('merchant.dashboard');
    }

    public function profile()
    {
        $profile = Auth::user()->merchant;
        return view('merchant.profile',compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'description' => 'nullable'
        ]);

        $user = Auth::user();

        Merchant::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $request->company_name,
                'address' => $request->address,
                'phone' => $request->phone,
                'description' => $request->description
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function menu()
    {
        return view('merchant.menu');
    }
}
