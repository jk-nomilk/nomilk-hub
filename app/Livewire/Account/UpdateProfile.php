<?php

namespace App\Livewire\Account;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateProfile extends Component
{
    use WithFileUploads;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255|unique:users,email')]
    public string $email = '';

    public $avatar;

    public int $uploadKey = 0;

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function clearForm(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->avatar = null;
        $this->uploadKey++;
        $this->resetValidation();
    }

    public function removeAvatar(): void
    {
        $user = Auth::user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
            $user->save();
        }

        $this->dispatch('toast', message: 'Avatar removed.');
        $this->dispatch('avatar-updated', url: null);
    }

    public function save(): void
    {
        $this->validateOnly('name');

        $user = Auth::user();

        if ($this->email !== $user->email) {
            $this->validateOnly('email');
        }

        if ($this->avatar) {
            $this->validate(['avatar' => 'image|max:2048']);

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $this->avatar->store('avatars', 'public');
            $this->avatar = null;
            $this->uploadKey++;

            $this->dispatch('avatar-updated', url: Storage::url($user->avatar));
        }

        $user->name = $this->name;
        $user->email = $this->email;
        $user->save();

        $this->dispatch('toast', message: 'Profile updated successfully.');
        $this->dispatch('profile-updated', name: $this->name, email: $this->email);
    }

    public function render(): View
    {
        return view('livewire.account.update-profile');
    }
}
