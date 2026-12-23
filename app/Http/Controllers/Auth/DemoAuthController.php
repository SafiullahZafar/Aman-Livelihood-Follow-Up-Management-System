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

    public function showDemo(Request $request): View|RedirectResponse
    {
        if (Auth::check() && $request->session()->get('demo_identity', false)) {
            return redirect()->route('dashboard');
        }

        $this->workspaceService->ensureBaselineExists();

        $gatePasswordConfigured = filled(config('demo.access_password'));
        $gateUnlocked = ! $gatePasswordConfigured || $request->session()->get('demo_gate_unlocked', false);

        return view('pages.auth.demo', [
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

        return back()->with('success', 'Demonstration access unlocked.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $candidate = User::where('email', $credentials['email'])->first();
        if ($candidate && ! $candidate->isActive()) {
            return back()->withErrors([
                'email' => 'This officer account is currently inactive. Please contact your Programme Manager.',
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->forget('demo_identity');
        $request->session()->forget(DemoWorkspaceService::SESSION_KEY);
        $this->workspaceService->currentWorkspace($request);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Signed in as ' . Auth::user()->name . ' (' . Auth::user()->designation . ').');
    }

    public function quickLogin(Request $request, string $role): RedirectResponse
    {
        if (filled(config('demo.access_password')) && ! $request->session()->get('demo_gate_unlocked', false)) {
            return redirect()->route('demo.show')->withErrors([
                'access_password' => 'Please unlock the demonstration access password first.',
            ]);
        }

        if (! in_array($role, [User::ROLE_PROGRAMME_MANAGER, User::ROLE_FIELD_OFFICER], true)) {
            abort(404);
        }

        $this->workspaceService->ensureBaselineExists();

        $user = $role === User::ROLE_FIELD_OFFICER
            ? (User::where('role', $role)->where('email', config('demo.accounts.field_officer.email'))->first()
                ?? User::where('role', $role)->where('is_active', true)->orderBy('id')->firstOrFail())
            : User::where('role', $role)->orderBy('id')->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('demo_identity', true);
        $this->workspaceService->currentWorkspace($request);

        return redirect()->route('dashboard')
            ->with('success', "Exploring as Demo ({$user->designation}).");
    }

    public function switchPerspective(Request $request): RedirectResponse
    {
        abort_unless($request->session()->get('demo_identity', false), 403, 'Role switching is only available in demonstration sessions.');

        $currentUser = $request->user();
        $targetRole = $currentUser->isProgrammeManager()
            ? User::ROLE_FIELD_OFFICER
            : User::ROLE_PROGRAMME_MANAGER;

        $targetUser = $targetRole === User::ROLE_FIELD_OFFICER
            ? (User::where('role', $targetRole)->where('email', config('demo.accounts.field_officer.email'))->first()
                ?? User::where('role', $targetRole)->where('is_active', true)->orderBy('id')->firstOrFail())
            : User::where('role', $targetRole)->orderBy('id')->firstOrFail();

        $workspaceKey = $request->session()->get(DemoWorkspaceService::SESSION_KEY);

        Auth::login($targetUser);
        $request->session()->regenerate();
        $request->session()->put('demo_identity', true);
        if ($workspaceKey) {
            $request->session()->put(DemoWorkspaceService::SESSION_KEY, $workspaceKey);
        }

        return back()->with('success', "Switched perspective to Demo ({$targetUser->designation}).");
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasDemo = (bool) $request->session()->get('demo_identity', false);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasDemo ? 'demo.show' : 'login')
            ->with('success', 'You have been signed out.');
    }
}
