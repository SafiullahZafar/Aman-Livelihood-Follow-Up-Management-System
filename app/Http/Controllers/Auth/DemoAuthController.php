<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DemoAuthController extends Controller
{
    public function __construct(private readonly DemoWorkspaceService $workspaceService)
    {
    }

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $this->workspaceService->ensureBaselineExists();

        $gatePasswordConfigured = filled(config('demo.access_password'));
        $gateUnlocked = ! $gatePasswordConfigured || $request->session()->get('demo_gate_unlocked', false);

        return view('pages.auth.login', [
            'gatePasswordConfigured' => $gatePasswordConfigured,
            'gateUnlocked' => $gateUnlocked,
        ]);
    }

    public function unlockGate(Request $request): RedirectResponse
    {
        $configured = (string) config('demo.access_password');

        $validated = $request->validate([
            'access_password' => ['required', 'string'],
        ]);

        if (! hash_equals($configured, $validated['access_password'])) {
            return back()->withErrors([
                'access_password' => 'Invalid demonstration access password.',
            ]);
        }

        $request->session()->put('demo_gate_unlocked', true);

        return redirect()->route('login')->with('success', 'Demonstration access unlocked.');
    }

    public function login(Request $request): RedirectResponse
    {
        if (filled(config('demo.access_password')) && ! $request->session()->get('demo_gate_unlocked', false)) {
            return back()->withErrors([
                'email' => 'Please enter the demonstration access password first.',
            ]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our demonstration records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->forget('demo_identity');
        $this->workspaceService->currentWorkspace($request);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Signed in as ' . Auth::user()->name . ' (' . Auth::user()->designation . ').');
    }

    public function quickLogin(Request $request, string $role): RedirectResponse
    {
        if (filled(config('demo.access_password')) && ! $request->session()->get('demo_gate_unlocked', false)) {
            return redirect()->route('login')->withErrors([
                'access_password' => 'Please unlock the demonstration access password first.',
            ]);
        }

        if (! in_array($role, [User::ROLE_PROGRAMME_MANAGER, User::ROLE_FIELD_OFFICER], true)) {
            abort(404);
        }

        $this->workspaceService->ensureBaselineExists();
        $user = User::where('role', $role)->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('demo_identity', true);
        $this->workspaceService->currentWorkspace($request);

        return redirect()->route('dashboard')
            ->with('success', "Exploring as Demo ({$user->designation}).");
    }

    public function switchPerspective(Request $request): RedirectResponse
    {
        $currentUser = $request->user();
        $targetRole = $currentUser->isProgrammeManager()
            ? User::ROLE_FIELD_OFFICER
            : User::ROLE_PROGRAMME_MANAGER;

        $targetUser = User::where('role', $targetRole)->firstOrFail();
        $workspaceKey = $request->session()->get(DemoWorkspaceService::SESSION_KEY);

        Auth::login($targetUser);
        $request->session()->regenerate();
        if ($workspaceKey) {
            $request->session()->put(DemoWorkspaceService::SESSION_KEY, $workspaceKey);
        }

        $displayName = $request->session()->get('demo_identity', false) ? 'Demo' : $targetUser->name;

        return back()->with('success', "Switched perspective to {$displayName} ({$targetUser->designation}).");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been signed out.');
    }
}

