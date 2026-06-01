<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string'],
            'address' => ['required', 'string'],
            'bankName' => ['required', 'string'],
            'accountNumber' => ['required', 'string'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('mitra');

        $bank = $request->bankName === 'Lainnya' ? $request->customBankName : $request->bankName;
        
        // Generate Affiliate Code (e.g. Budi -> BUDI001, BUDI002 if duplicate is possible, but simple for now)
        $baseCode = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $request->name), 0, 5));
        $uniqueNum = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $affiliateCode = $baseCode . $uniqueNum;

        \App\Models\AffiliateProfile::create([
            'user_id' => $user->id,
            'affiliate_code' => $affiliateCode,
            'phone' => $request->phone,
            'address' => $request->address,
            'bank_name' => $bank,
            'account_number' => $request->accountNumber,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
