<?php

namespace App\Livewire\Account;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Livewire\Component;

class UpdatePassword extends Component
{
    public string $currentPassword = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public function clearForm(): void
    {
        $this->currentPassword = '';
        $this->password = '';
        $this->passwordConfirmation = '';
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate([
            'currentPassword' => ['required'],
            'password' => ['required', 'confirmed', Password::min(12)],
            'passwordConfirmation' => ['required'],
        ]);

        $user = Auth::user();

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'The current password is incorrect.');

            return;
        }

        $user->password = Hash::make($this->password);
        $user->save();

        $this->clearForm();
        $this->dispatch('toast', message: 'Password updated successfully.');
    }

    public function render(): View
    {
        return view('livewire.account.update-password');
    }
}
