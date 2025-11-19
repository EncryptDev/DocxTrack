<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use App\Services\UserService;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $userId;

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role_id;
    public $is_active = true;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean',
        ];

        if (!$this->editMode || $this->password) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function edit($userId)
    {
        $user = User::findOrFail($userId);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_id = $user->role_id;
        $this->is_active = $user->is_active;
        $this->password = '';
        $this->password_confirmation = '';

        $this->editMode = true;
        $this->showModal = true;
    }

    public function save(UserService $service)
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'is_active' => $this->is_active,
        ];

        if ($this->password) {
            $data['password'] = $this->password;
        }

        if ($this->editMode) {
            $user = User::findOrFail($this->userId);
            $service->updateUser($user, $data);
            session()->flash('success', 'User updated successfully!');
        } else {
            $data['password'] = $this->password;
            $service->createUser($data);
            session()->flash('success', 'User created successfully!');
        }

        $this->closeModal();
    }

    public function toggleStatus($userId, UserService $service)
    {
        $user = User::findOrFail($userId);
        $service->toggleUserStatus($user);
        session()->flash('success', 'User status updated!');
    }

    public function confirmDelete($userId)
    {
        $this->dispatch('confirm-delete', userId: $userId);
    }

    public function delete($userId, UserService $service)
    {
        if ($userId == auth()->id()) {
            session()->flash('error', 'You cannot delete your own account!');
            return;
        }

        $user = User::findOrFail($userId);
        $service->deleteUser($user);
        session()->flash('success', 'User deleted successfully!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role_id = null;
        $this->is_active = true;
        $this->resetValidation();
    }

    public function render()
    {
        $users = User::with('role')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        $roles = Role::all();

        return view('livewire.admin.user-management', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }
}
