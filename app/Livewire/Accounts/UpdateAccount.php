<?php

namespace App\Livewire\Accounts;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateAccount extends Component
{
    use WithFileUploads;

    public User $account;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $avatarSource = 'color';

    public string $avatarColor = 'zinc-600';

    public $avatar;

    public bool $pendingRemoveAvatar = false;

    public int $uploadKey = 0;

    public function mount(User $account): void
    {
        $this->account = $account;
        $this->name = $account->name;
        $this->email = $account->email;
        $this->avatarSource = $account->avatar_source ?? 'color';
        $this->avatarColor = $account->avatar_color ?? 'zinc-600';
    }

    public function clearForm(): void
    {
        $this->name = $this->account->name;
        $this->email = $this->account->email;
        $this->avatarSource = $this->account->avatar_source ?? 'color';
        $this->avatarColor = $this->account->avatar_color ?? 'zinc-600';
        $this->password = '';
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
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$this->account->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'avatar_source' => $this->avatarSource,
            'avatar_color' => $this->avatarColor,
        ];

        if ($this->password !== '') {
            $data['password'] = Hash::make($this->password);
            $this->password = '';
        }

        if ($this->avatarSource === 'upload') {
            if ($this->pendingRemoveAvatar) {
                if ($this->account->avatar) {
                    Storage::disk('public')->delete($this->account->avatar);
                }
                $data['avatar'] = null;
                $this->pendingRemoveAvatar = false;
            } elseif ($this->avatar) {
                $this->validate(['avatar' => 'image|max:2048']);

                if ($this->account->avatar) {
                    Storage::disk('public')->delete($this->account->avatar);
                }

                $data['avatar'] = $this->avatar->store('avatars', 'public');
                $this->avatar = null;
                $this->uploadKey++;
            }
        } else {
            if ($this->account->avatar) {
                Storage::disk('public')->delete($this->account->avatar);
            }
            $data['avatar'] = null;
        }

        $this->account->update($data);

        $this->dispatch('toast', message: 'Account updated.');
    }

    public function render(): View
    {
        return view('livewire.accounts.update-account');
    }
}
