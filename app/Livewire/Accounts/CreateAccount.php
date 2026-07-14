<?php

namespace App\Livewire\Accounts;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Livewire\Component;

class CreateAccount extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public function create(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $this->redirect(route('accounts.show', $user), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.accounts.create-account');
    }
}
