<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    // ── Register ──────────────────────────────────────────────────────────────

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && ! Auth::user()->is_admin) {
            return redirect()->route('storefront.index');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::query()->create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);

        // Merge session cart → DB cart
        $this->mergeSessionCart($user);

        $request->session()->regenerate();

        return redirect()->intended(route('storefront.index'))
            ->with('success', "Selamat datang, {$user->name}! Akun berhasil dibuat.");
    }

    // ── Login ─────────────────────────────────────────────────────────────────

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && ! Auth::user()->is_admin) {
            return redirect()->route('storefront.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        if (Auth::user()->is_admin) {
            Auth::logout();
            return back()->withErrors(['email' => 'Silakan gunakan panel admin untuk masuk.'])->onlyInput('email');
        }

        $this->mergeSessionCart(Auth::user());

        $request->session()->regenerate();

        return redirect()->intended(route('storefront.index'))
            ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
    }

    // ── Logout ────────────────────────────────────────────────────────────────

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('storefront.index');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function mergeSessionCart(User $user): void
    {
        $sessionCart = session('cart', []);

        foreach ($sessionCart as $item) {
            $existing = CartItem::query()
                ->where('user_id', $user->id)
                ->where('product_id', $item['product_id'])
                ->first();

            if ($existing) {
                $existing->increment('quantity', (int) $item['quantity']);
            } else {
                CartItem::query()->create([
                    'user_id'    => $user->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => (int) $item['quantity'],
                ]);
            }
        }

        session()->forget('cart');
    }
}
