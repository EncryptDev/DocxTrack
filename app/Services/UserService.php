<?php
namespace App\Services;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        AuditLog::log(
            'user_created',
            "User '{$user->name}' created",
            'user',
            $user->id
        );

        return $user;
    }

    public function updateUser(User $user, array $data): User
    {
        $updateData = [
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'role_id' => $data['role_id'] ?? $user->role_id,
            'is_active' => $data['is_active'] ?? $user->is_active,
        ];

        if (isset($data['password']) && !empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        AuditLog::log(
            'user_updated',
            "User '{$user->name}' updated",
            'user',
            $user->id
        );

        return $user;
    }

    public function toggleUserStatus(User $user): User
    {
        $user->update(['is_active' => !$user->is_active]);

        AuditLog::log(
            'user_status_changed',
            "User '{$user->name}' " . ($user->is_active ? 'activated' : 'deactivated'),
            'user',
            $user->id
        );

        return $user;
    }

    public function resetPassword(User $user, string $newPassword): User
    {
        $user->update(['password' => Hash::make($newPassword)]);

        AuditLog::log(
            'password_reset',
            "Password reset for user '{$user->name}'",
            'user',
            $user->id
        );

        return $user;
    }

    public function deleteUser(User $user): bool
    {
        AuditLog::log(
            'user_deleted',
            "User '{$user->name}' deleted",
            'user',
            $user->id
        );

        return $user->delete();
    }
}
