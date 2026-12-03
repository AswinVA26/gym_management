<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantService;
use App\Support\PasswordHash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class GymRegistrationController extends Controller
{
    public function __construct(
        protected TenantService $tenants,
    ) {}

    /**
     * Self-service gym signup. The gym is provisioned immediately on a
     * seven-day free trial and waits for a platform admin to approve it.
     */
    public function register(Request $request)
    {
        if (! User::where('role', User::ROLE_SUPER_ADMIN)->exists()) {
            $message = 'Set up the platform owner before creating gyms.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()->route('register')->with('flash_warning', $message);
        }

        $request->merge([
            'gym_slug' => Str::lower((string) Str::slug(
                (string) ($request->input('gym_slug') ?: $request->input('gym_name')),
                ''
            )),
        ]);

        $data = $request->validateWithBag('gymSignup', [
            'gym_owner_name' => ['required', 'string', 'max:255'],
            'gym_owner_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'gym_password' => ['required', 'string', 'min:10', 'confirmed'],
            'gym_name' => ['required', 'string', 'max:255'],
            'gym_slug' => ['required', 'string', 'max:32', 'regex:/^[a-z][a-z0-9_]{2,30}$/', 'unique:tenants,slug'],
        ], [
            'gym_slug.regex' => 'The gym URL may only contain lowercase letters, numbers and underscores.',
            'gym_slug.unique' => 'That gym URL is already taken. Please choose another one.',
        ]);

        try {
            $tenant = $this->tenants->create([
                'name' => $data['gym_name'],
                'slug' => $data['gym_slug'],
                'status' => Tenant::STATUS_PENDING,
            ]);
        } catch (Throwable $e) {
            report($e);

            $message = 'We could not provision your gym right now. Please try again.';

            if ($request->expectsJson()) {
                return response()->json($this->errorPayload($message, $e), 422);
            }

            return back()->withInput()->withErrors(['gym_slug' => $message], 'gymSignup');
        }

        try {
            $admin = new User([
                'name' => $data['gym_owner_name'],
                'email' => $data['gym_owner_email'],
                'tenant_id' => $tenant->id,
                'role' => User::ROLE_GYM_ADMIN,
                'status' => true,
            ]);

            PasswordHash::set($admin, $data['gym_password']);
            $admin->save();
        } catch (Throwable $e) {
            $this->tenants->delete($tenant);
            report($e);

            $message = 'We could not create your account. Please try again.';

            if ($request->expectsJson()) {
                return response()->json($this->errorPayload($message, $e), 422);
            }

            return back()->withInput()->withErrors(['gym_owner_email' => $message], 'gymSignup');
        }

        Auth::login($admin);
        $request->session()->regenerate();

        $message = 'Welcome! '.$tenant->name.' is on a free trial until '
            .$tenant->trial_ends_at->format('M j, Y').'. A platform admin will review it shortly.';

        if ($request->expectsJson()) {
            $request->session()->flash('flash_success', $message);

            return response()->json([
                'message' => $message,
                'redirect' => route('app.dashboard'),
            ]);
        }

        return redirect()->route('app.dashboard')->with('flash_success', $message);
    }

    /**
     * Include the real failure reason only when request-level debugging is on.
     *
     * @return array<string, string>
     */
    protected function errorPayload(string $message, Throwable $e): array
    {
        $payload = ['message' => $message];

        if ((bool) config('app.debug')) {
            $payload['debug'] = $e->getMessage();
        }

        return $payload;
    }
}
