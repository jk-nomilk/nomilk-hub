<?php

namespace App\Livewire\Account;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class UpdateNotifications extends Component
{
    /** @var array<string, array<string, bool>> */
    public array $preferences = [];

    /** @var array<string, array<string, array<string, string>>> */
    public array $categories = [
        'deployments' => [
            'label' => 'Deployments',
            'description' => 'Notifications about your site deployment activity.',
            'events' => [
                'started' => ['label' => 'Deployment started'],
                'succeeded' => ['label' => 'Deployment succeeded'],
                'failed' => ['label' => 'Deployment failed'],
            ],
        ],
        'sites' => [
            'label' => 'Sites',
            'description' => 'Get notified when a site goes down or comes back online.',
            'events' => [
                'down' => ['label' => 'Site is down'],
                'up' => ['label' => 'Site is back online'],
            ],
        ],
        'backups' => [
            'label' => 'Backups',
            'description' => 'Stay informed about your backup results.',
            'events' => [
                'succeeded' => ['label' => 'Backup succeeded'],
                'failed' => ['label' => 'Backup failed'],
            ],
        ],
        'security' => [
            'label' => 'Security',
            'description' => 'Alerts for important account security events.',
            'events' => [
                'new_login' => ['label' => 'New login detected'],
                'password_changed' => ['label' => 'Password changed'],
            ],
        ],
    ];

    /** @var string[] */
    public array $channels = ['email', 'in_app', 'slack'];

    public function mount(): void
    {
        $saved = Auth::user()->notification_preferences ?? [];

        foreach ($this->categories as $category => $config) {
            foreach ($config['events'] as $event => $eventConfig) {
                foreach ($this->channels as $channel) {
                    $this->preferences[$category][$event][$channel] = (bool) ($saved[$category][$event][$channel] ?? false);
                }
            }
        }
    }

    public function toggle(string $category, string $event, string $channel): void
    {
        if (
            ! isset($this->categories[$category]) ||
            ! isset($this->categories[$category]['events'][$event]) ||
            ! in_array($channel, $this->channels)
        ) {
            return;
        }

        $this->preferences[$category][$event][$channel] = ! $this->preferences[$category][$event][$channel];

        Auth::user()->update(['notification_preferences' => $this->preferences]);

        $this->dispatch('toast', message: 'Notification preferences saved.');
    }

    public function render(): View
    {
        return view('livewire.account.update-notifications');
    }
}
