<?php

namespace App\Console\Commands;

use App\Models\Location;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateSystemOwner extends Command
{
    protected $signature = 'pharmacy:create-owner';

    protected $description = 'Securely provision the first pharmacy System Owner account';

    public function handle(): int
    {
        // Locate the built-in owner role.
        $ownerRole = Role::where('name', 'owner')->first();

        if (!$ownerRole) {
            $this->error('The owner role does not exist.');
            $this->line('Run the pharmacy database seeders first.');

            return self::FAILURE;
        }

        // This command is intended only for initial provisioning.
        if ($ownerRole->users()->exists()) {
            $this->error('A System Owner account has already been provisioned.');
            $this->line('Use the authorized user-management functionality for future accounts.');

            return self::FAILURE;
        }

        // Ensure permissions have been seeded.
        $permissionIds = Permission::pluck('id')->all();

        if (empty($permissionIds)) {
            $this->error('No permissions were found. Run the permission seeders first.');

            return self::FAILURE;
        }

        // Verify the three initial locations exist.
        $locations = Location::whereIn('code', [
            'MAIN-WH',
            'MAIN-SHOP',
            'TRANSIT',
        ])->get()->keyBy('code');

        if ($locations->count() !== 3) {
            $this->error('One or more required pharmacy locations are missing.');

            return self::FAILURE;
        }

        $this->newLine();

        $this->components->info('Initial System Owner Provisioning');

        $this->newLine();

        // Collect account information.
        $name = trim((string) $this->ask('Owner full name'));

        if ($name === '') {
            $this->error('The owner name is required.');

            return self::FAILURE;
        }

        $email = mb_strtolower(
            trim((string) $this->ask('Owner email address'))
        );

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please enter a valid email address.');

            return self::FAILURE;
        }

        // Do not overwrite existing accounts.
        if (User::where('email', $email)->exists()) {
            $this->error('This email address already belongs to an account.');

            $this->line('Choose a different email address. No existing account was changed.');

            return self::FAILURE;
        }

        // Password entry is hidden in the terminal.
        $password = (string) $this->secret('Owner password');

        $passwordConfirmation = (string) $this->secret(
            'Confirm owner password'
        );

        if ($password !== $passwordConfirmation || $password === '') {
            $this->error('The passwords do not match or are empty.');

            return self::FAILURE;
        }

        // Enforce a strong initial password.
        if (
            mb_strlen($password) < 12 ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            $this->error(
                'Password must contain at least 12 characters, including uppercase, lowercase, a number and a symbol.'
            );

            return self::FAILURE;
        }

        $this->newLine();

        $this->components->twoColumnDetail(
            'Owner account',
            $email
        );

        $this->components->twoColumnDetail(
            'Primary location',
            'Main Shop'
        );

        $this->components->twoColumnDetail(
            'Role',
            'System Owner'
        );

        $this->newLine();

        if (!$this->confirm('Proceed with creating this System Owner account?', false)) {
            $this->warn('Provisioning cancelled.');

            return self::FAILURE;
        }

        // Create everything as one database transaction.
        $user = DB::transaction(function () use (
            $name,
            $email,
            $password,
            $ownerRole,
            $permissionIds,
            $locations
        ) {
            // Give the owner every currently registered permission.
            $ownerRole->permissions()->sync($permissionIds);

            // Create the account. The User model's hashed cast
            // automatically hashes the supplied password.
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            // Assign the System Owner role.
            $user->roles()->attach($ownerRole->id, [
                'assigned_by' => null,
            ]);

            // Assign access to all three pharmacy locations.
            // Main Shop will be the owner's primary location.
            $user->locations()->sync([
                $locations['MAIN-WH']->id => [
                    'is_primary' => false,
                ],

                $locations['MAIN-SHOP']->id => [
                    'is_primary' => true,
                ],

                $locations['TRANSIT']->id => [
                    'is_primary' => false,
                ],
            ]);

            return $user;
        });

        $this->newLine();

        $this->components->success(
            'System Owner account created successfully.'
        );

        $this->line("Account ID: {$user->id}");
        $this->line("Name: {$user->name}");
        $this->line("Email: {$user->email}");
        $this->line('Role: System Owner');
        $this->line('Primary location: Main Shop');
        $this->line('Assigned locations: 3');

        $this->newLine();

        $this->warn('Keep your administrator credentials secure.');

        return self::SUCCESS;
    }
}