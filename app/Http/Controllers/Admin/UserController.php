<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOrderAssignment;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    private const PASSWORD_MESSAGES = [
        'password.regex' => 'Include at least one special character, such as !, @, or #.',
    ];

    /**
     * @return list<string|Rules\Password>
     */
    private function staffPasswordRules(): array
    {
        return [
            'bail',
            'required',
            'string',
            'confirmed',
            'regex:/[\p{P}\p{S}]/u',
            app()->isProduction()
                ? Rules\Password::defaults()
                : Rules\Password::min(12)->mixedCase()->numbers(),
        ];
    }

    /**
     * Display all staff accounts.
     */
    public function index(): View
    {
        $staff = User::whereIn('role', ['admin', 'supervisor', 'mechanic'])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $staffData = $staff->map(function ($user) {
            return [
                'id' => $user->id,

                'full_name' => trim(
                    $user->first_name.' '.
                    ($user->middle_name ? $user->middle_name.' ' : '').
                    $user->last_name
                ),

                'initials' => $user->initials(),
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
                'last_name' => $user->last_name,

                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'status_url' => route('admin.staff.status.update', $user),

                // Used by the frontend to identify the currently
                // authenticated account.
                'password_url' => route('admin.staff.password.update', $user),
                'is_current_user' => auth()->id() === $user->id,
            ];
        })->values();

        return view('admin.staff', [
            'staff' => $staff,
            'staffData' => $staffData,
        ]);
    }

    /**
     * Show the create staff form.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a new staff account.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
            ],

            'role' => [
                'required',
                'in:supervisor,mechanic',
            ],

            'password' => $this->staffPasswordRules(),
        ], self::PASSWORD_MESSAGES);

        $fullName = trim(
            $request->first_name.' '.
            ($request->middle_name ? $request->middle_name.' ' : '').
            $request->last_name
        );

        $user = User::create([
            'name' => $fullName,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($user->role === 'mechanic') {
            Staff::create([
                'user_id' => $user->id,
                'staff_first' => $user->first_name,
                'staff_middle' => $user->middle_name,
                'staff_last' => $user->last_name,
                'contact_number' => 9000000000,
                'address' => 'Not provided',
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()
            ->route('admin.staff')
            ->with('success', 'User account created successfully.');
    }

    /**
     * Update a staff account.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email,'.$user->id,
            ],

            'role' => [
                'required',
                'in:admin,supervisor,mechanic',
            ],

            'confirm_role_change' => $user->role !== $request->input('role')
                ? ['accepted']
                : [],
        ], [
            'confirm_role_change.accepted' => 'Confirm the role change before saving.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | PREVENT SELF ROLE CHANGE
        |--------------------------------------------------------------------------
        |
        | If the admin is editing their own account, their role MUST NOT
        | change.
        |
        | This prevents:
        |
        | Admin -> Supervisor
        | Admin -> Mechanic
        |
        | while the admin is currently logged in.
        |
        | Otherwise the next request would fail the admin role middleware
        | and return HTTP 403.
        |
        */

        $isEditingSelf = auth()->id() === $user->id;

        if ($isEditingSelf) {
            $request->merge([
                'role' => $user->role,
            ]);
        }

        $fullName = trim(
            $request->first_name.' '.
            ($request->middle_name ? $request->middle_name.' ' : '').
            $request->last_name
        );

        DB::transaction(function () use ($user, $request, $fullName) {
            $user->update([
                'name' => $fullName,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            if ($user->role === 'mechanic') {
                Staff::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'staff_first' => $user->first_name,
                        'staff_middle' => $user->middle_name,
                        'staff_last' => $user->last_name,
                        'contact_number' => 9000000000,
                        'address' => 'Not provided',
                        'created_by' => auth()->id(),
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.staff')
            ->with(
                'success',
                $isEditingSelf
                    ? 'Your account was updated successfully. Your role cannot be changed while you are logged in.'
                    : 'Staff account updated successfully.'
            );
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:active,disabled'],
        ]);

        $user->status = $validated['status'];

        if ($user->isDisabled()) {
            $user->setRememberToken(Str::random(60));
        }

        $user->save();

        return redirect()->route('admin.staff')->with('success', $user->isDisabled()
            ? 'Staff account disabled.'
            : 'Staff account activated.');
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $credentials = $request->validate([
            'current_password' => ['required', 'string'],
        ]);

        if (! Hash::check($credentials['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password for this staff account is incorrect.',
            ]);
        }

        $validated = $request->validate([
            'password' => $this->staffPasswordRules(),
        ], self::PASSWORD_MESSAGES);

        $user->password = Hash::make($validated['password']);
        $user->setRememberToken(Str::random(60));
        $user->save();

        event(new PasswordReset($user));

        return redirect()->route('admin.staff')->with('success', 'Staff password updated successfully.');
    }

    /**
     * Delete a staff account.
     */
    public function destroy(User $user): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | PREVENT SELF DELETE
        |--------------------------------------------------------------------------
        |
        | An administrator must not be able to delete the account that
        | is currently being used to access the admin panel.
        |
        */

        if (auth()->id() === $user->id) {
            return redirect()
                ->route('admin.staff')
                ->with(
                    'error',
                    'You cannot delete the account you are currently logged in with.'
                );
        }

        if (JobOrderAssignment::whereHas('staff', fn ($q) => $q->where('user_id', $user->id))->exists()) {
            return redirect()->route('admin.staff')->with('error', 'This staff account cannot be deleted because it has job-order assignments.');
        }

        DB::transaction(function () use ($user) {
            Staff::where('user_id', $user->id)->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.staff')
            ->with(
                'success',
                'Staff account deleted successfully.'
            );
    }
}
