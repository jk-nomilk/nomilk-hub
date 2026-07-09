<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use App\Support\DatabaseGui;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class UpdateDatabaseInfo extends Component
{
    public Site $site;

    public string $databaseName = '';

    public string $databaseUser = '';

    public string $databaseHost = 'localhost';

    public string $databasePassword = '';

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->databaseName = $this->site->database_name ?? '';
        $this->databaseUser = $this->site->database_user ?? '';
        $this->databaseHost = $this->site->database_host ?? 'localhost';
        $this->databasePassword = $this->site->database_password ?? '';
    }

    public function clearForm(): void
    {
        $this->databaseName = $this->site->database_name ?? '';
        $this->databaseUser = $this->site->database_user ?? '';
        $this->databaseHost = $this->site->database_host ?? 'localhost';
        $this->databasePassword = $this->site->database_password ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'databaseName' => 'nullable|string|max:255',
            'databaseUser' => 'nullable|string|max:255',
            'databaseHost' => 'nullable|string|max:255',
            'databasePassword' => 'nullable|string|max:255',
        ]);

        $this->site->update([
            'database_name' => $this->databaseName ?: null,
            'database_user' => $this->databaseUser ?: null,
            'database_host' => $this->databaseHost ?: 'localhost',
            'database_password' => $this->databasePassword ?: null,
        ]);

        $this->dispatch('toast', message: 'Database info saved.');
    }

    public function render(): View
    {
        $gui = Auth::user()->database_gui;
        $canOpen = $gui
            && $this->site->database_name
            && $this->site->database_user
            && $this->site->database_password;

        $openUrl = $canOpen
            ? DatabaseGui::buildUrl($gui, $this->site->database_host ?? 'localhost', $this->site->database_user, $this->site->database_password, $this->site->database_name)
            : null;

        return view('livewire.sites.update-database-info', [
            'openUrl' => $openUrl,
            'hasGui' => (bool) $gui,
        ]);
    }
}
