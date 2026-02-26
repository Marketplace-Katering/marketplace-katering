<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function dashboard()
    {
        return view('merchant.dashboard');
    }

    public function profile()
    {
        $profile = Auth::user()->merchant;
        return view('merchant.profile', compact('profile'));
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
        $merchant = Auth::user()->merchant;

        if (!$merchant) {
            abort(403);
        }

        $menus = $merchant->menus()->latest()->get();

        return view('merchant.menu', compact('menus'));
    }

    public function createMenu(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $merchant = Auth::user()->merchant;

        $data = $request->only(['name', 'description', 'price']);
        $data['merchant_id'] = $merchant->id;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        Menu::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan');
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        if ($menu->merchant_id != Auth::user()->merchant->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->only(['name', 'description', 'price']);

        if ($request->hasFile('photo')) {

            // hapus foto lama jika ada
            if ($menu->photo && Storage::disk('public')->exists($menu->photo)) {
                Storage::disk('public')->delete($menu->photo);
            }

            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $menu->update($data);

        return back()->with('success', 'Menu berhasil diperbarui');
    }

    public function deleteMenu(Menu $menu)
    {
        if ($menu->merchant_id != Auth::user()->merchant->id) {
            abort(403);
        }

        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus');
    }
}
