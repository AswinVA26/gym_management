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
            return redirect()->route('register')
                ->with('flash_warning', 'Set up the platform owner before creating gyms.');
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

            return back()->withInput()->withErrors([
                'gym_slug' => 'We could not provision your gym right now. Please try again.',
            ], 'gymSignup');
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

            return back()->withInput()->withErrors([
                'gym_owner_email' => 'We could not create your account. Please try again.',
            ], 'gymSignup');
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('app.dashboard')->with(
            'flash_success',
            'Welcome! '.$tenant->name.' is on a free trial until '
                .$tenant->trial_ends_at->format('M j, Y').'. A platform admin will review it shortly.'
        );
    }
}
