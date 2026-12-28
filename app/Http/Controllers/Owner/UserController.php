<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    /**
     * Display all pharmacy employees.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $users = User::with([
            'roles:id,name,display_name',
            'locations:id,name,code',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('owner.users.index', compact('users', 'search'));
    }

    /**
     * Display the employee creation form.
     */
    public function create(): View
    {
        return view('owner.users.create', [
            'roles' => $this->assignableRoles(),
            'locations' => $this->activeLocations(),
        ]);
    }

    /**
     * Create a new employee.
     */
    /**
 * Create a new employee.
 */
public function store(Request $request): RedirectResponse
{
    $data = $this->validateEmployeeData($request);

    $user = DB::transaction(function () use ($data, $request) {

        // Create employee with the password entered by the owner.
        // Laravel's hashed cast automatically hashes the password.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        // Assign selected roles.
        $user->roles()->sync(
            $this->roleAssignments(
                $data['roles'],
                $request->user()->id
            )
        );

        // Assign authorized locations.
        $user->locations()->sync(
            $this->locationAssignments($data)
        );

        return $user;
    });

    return redirect()
        ->route('owner.users.index')
        ->with(
            'success',
            "Employee {$user->name} was created successfully. Their initial password has been configured."
        );
}

    /**
     * Display the employee editing form.
     */
    public function edit(User $user): View
    {
        $this->ensureEmployeeIsManageable($user);

        $user->load([
            'roles:id,name,display_name',
            'locations:id,name,code',
        ]);

        $primaryLocationId = $user->locations
            ->first(fn ($location) => (bool) $location->pivot->is_primary)
            ?->id;

        return view('owner.users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles(),
            'locations' => $this->activeLocations(),
            'primaryLocationId' => $primaryLocationId,
        ]);
    }

    /**
     * Update employee details and assignments.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureEmployeeIsManageable($user);

        $data = $this->validateEmployeeData($request, $user);

        DB::transaction(function () use ($data, $user, $request) {

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $user->roles()->sync(
                $this->roleAssignments(
                    $data['roles'],
                    $request->user()->id
                )
            );

            $user->locations()->sync(
                $this->locationAssignments($data)
            );
        });

        return redirect()
            ->route('owner.users.index')
            ->with('success', 'Employee information and assignments updated successfully.');
    }

    /**
     * Activate or deactivate an employee.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $this->ensureEmployeeIsManageable($user);

        $user->is_active = !$user->is_active;
        $user->save();

        $message = $user->is_active
            ? 'Employee account activated successfully.'
            : 'Employee account deactivated successfully.';

        return back()->with('success', $message);
    }

    /**
     * Send an employee a password setup/reset link.
     */
    public function sendPasswordReset(User $user): RedirectResponse
    {
        $this->ensureEmployeeIsManageable($user);

        if (!$user->is_active) {
            return back()->with(
                'warning',
                'Reactivate this employee account before sending a password setup link.'
            );
        }

        if (config('mail.default') === 'log') {

    return back()->with(
        'warning',
        'Email delivery is not configured yet. The password reset link cannot be delivered until SMTP is configured.'
    );

}

        try {
            $status = Password::sendResetLink([
                'email' => $user->email,
            ]);

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with(
                    'success',
                    "A password reset notification was generated for {$user->email}."
                );
            }

        } catch (Throwable $exception) {
            report($exception);
        }

        return back()->with(
            'warning',
            'The password reset notification could not be completed. Check your mail configuration and try again.'
        );
    }

    /**
     * Only ordinary employee accounts can be managed here.
     * System Owner accounts remain protected.
     */
    private function ensureEmployeeIsManageable(User $user): void
    {
        abort_if(
            $user->hasAnyRole('owner'),
            403,
            'System Owner accounts cannot be modified through ordinary employee management.'
        );
    }

    /**
     * Available roles, excluding the privileged owner role.
     */
    private function assignableRoles()
    {
        return Role::where('name', '!=', 'owner')
            ->orderBy('display_name')
            ->get();
    }

    /**
     * Only active locations can be assigned.
     */
    private function activeLocations()
    {
        return Location::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Validate employee data and assignments.
     */
    /**
 * Validate employee data and assignments.
 */
private function validateEmployeeData(
    Request $request,
    ?User $user = null
): array {

    $emailRule = Rule::unique('users', 'email');

    if ($user) {
        $emailRule->ignore($user->id);
    }

    $rules = [

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            $emailRule,
        ],

        'roles' => [
            'required',
            'array',
            'min:1',
        ],

        'roles.*' => [
            'required',
            'integer',
            'distinct',
            Rule::exists('roles', 'id')->where(
                fn ($query) => $query->where('name', '!=', 'owner')
            ),
        ],

        'locations' => [
            'required',
            'array',
            'min:1',
        ],

        'locations.*' => [
            'required',
            'integer',
            'distinct',
            Rule::exists('locations', 'id')->where(
                fn ($query) => $query->where('is_active', true)
            ),
        ],

        'primary_location' => [
            'required',
            'integer',
            'exists:locations,id',
        ],

    ];

    // Password is mandatory during employee creation.
    // Editing an employee does not change their password.
    if (!$user) {

        $rules['password'] = [
            'required',
            'string',
            'confirmed',

            PasswordRule::min(12)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ];

    }

    $data = $request->validate($rules);

    // The primary location must also be selected.
    $selectedLocations = array_map(
        'intval',
        $data['locations']
    );

    if (!in_array(
        (int) $data['primary_location'],
        $selectedLocations,
        true
    )) {
        throw ValidationException::withMessages([
            'primary_location' =>
                'The primary location must also be selected in the location assignments.',
        ]);
    }

    return $data;
}

    /**
     * Prepare role assignments and record who assigned them.
     */
    private function roleAssignments(
        array $roleIds,
        int $assignedBy
    ): array {

        return collect($roleIds)
            ->mapWithKeys(fn ($roleId) => [
                (int) $roleId => [
                    'assigned_by' => $assignedBy,
                ],
            ])
            ->all();
    }

    /**
     * Prepare location assignments with exactly one primary location.
     */
    private function locationAssignments(array $data): array
    {
        return collect($data['locations'])
            ->mapWithKeys(fn ($locationId) => [
                (int) $locationId => [
                    'is_primary' =>
                        (int) $locationId === (int) $data['primary_location'],
                ],
            ])
            ->all();
    }
}