<?php
namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\UserService;
use Livewire\Component;

class ResetPassword extends Component
{
    public $userId;
    public $userName;
    public $newPassword;
    public $newPassword_confirmation;
    public $showModal = false;

    protected $rules = [
        'newPassword' => 'required|string|min:8|confirmed',
    ];

    public function openModal($userId)
    {
        $user = User::findOrFail($userId);
        $this->userId = $user->id;
        $this->userName = $user->name;
        $this->showModal = true;
    }

    public function resetPassword(UserService $service)
    {
        $this->validate();

        $user = User::findOrFail($this->userId);
        $service->resetPassword($user, $this->newPassword);

        session()->flash('success', 'Password reset successfully!');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->userId = null;
        $this->userName = '';
        $this->newPassword = '';
        $this->newPassword_confirmation = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.reset-password');
    }
}
