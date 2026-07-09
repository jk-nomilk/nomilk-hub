<?php

namespace App\Livewire\Account;

use App\Support\DatabaseGui;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class UpdateDatabasePreferences extends Component
{
    public ?string $databaseGui = null;

    public function mount(): void
    {
        $this->databaseGui = Auth::user()->database_gui;
    }

    public function clearForm(): void
    {
        $this->databaseGui = Auth::user()->database_gui;
    }

    public function save(): void
    {
        Auth::user()->update(['database_gui' => $this->databaseGui ?: null]);

        $this->dispatch('toast', message: 'Preferences saved.');
    }

    public function render(): View
    {
        return view('livewire.account.update-database-preferences', [
            'installedGuis' => DatabaseGui::installed(),
        ]);
    }
}
