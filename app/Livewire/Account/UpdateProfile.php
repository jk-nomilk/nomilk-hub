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

    public string $avatarSource = 'color';

    public string $avatarColor = 'zinc-600';

    public bool $pendingRemoveAvatar = false;

    public int $uploadKey = 0;

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->avatarSource = $user->avatar_source ?? 'color';
        $this->avatarColor = $user->avatar_color ?? 'zinc-600';
    }

    public function clearForm(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->avatarSource = $user->avatar_source ?? 'color';
        $this->avatarColor = $user->avatar_color ?? 'zinc-600';
        $this->avatar = null;
        $this->pendingRemoveAvatar = false;
        $this->uploadKey++;
        $this->resetValidation();
    }

    public function removeAvatar(): void
    {
        $this->pendingRemoveAvatar = true;
    }

    public function clearAvatarImage(): void
    {
        $this->avatar = null;
        $this->uploadKey++;
    }

    public function save(): void
    {
        $this->validateOnly('name');

        $user = Auth::user();

        if ($this->email !== $user->email) {
            $this->validateOnly('email');
        }

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'avatar_source' => $this->avatarSource,
            'avatar_color' => $this->avatarColor,
        ];

        if ($this->avatarSource === 'upload') {
            if ($this->pendingRemoveAvatar) {
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $data['avatar'] = null;
                $this->pendingRemoveAvatar = false;
                $this->dispatch('avatar-updated', url: null);
            } elseif ($this->avatar) {
                $this->validate(['avatar' => 'image|max:2048']);

                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $data['avatar'] = $this->avatar->store('avatars', 'public');
                $this->avatar = null;
                $this->uploadKey++;

                $this->dispatch('avatar-updated', url: Storage::url($data['avatar']));
            }
        } else {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
            $this->dispatch('avatar-updated', url: null);
        }

        $user->fill($data)->save();

        $this->dispatch('toast', message: 'Profile updated successfully.');
        $this->dispatch('profile-updated', name: $this->name, email: $this->email);
        $this->dispatch('avatar-appearance-updated', color: $this->avatarColor, source: $this->avatarSource);
    }

    public function render(): View
    {
        return view('livewire.account.update-profile');
    }
}
