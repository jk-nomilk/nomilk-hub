<?php

namespace App\Livewire\Account;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Livewire\Component;

class ActiveSessions extends Component
{
    public string $password = '';

    public bool $confirmingLogout = false;

    public function revokeSession(string $sessionId): void
    {
        if ($sessionId === session()->getId()) {
            return;
        }

        DB::table('sessions')->where('id', $sessionId)->delete();
    }

    public function confirmRevokeAll(): void
    {
        $this->confirmingLogout = true;
    }

    public function revokeAllOtherSessions(): void
    {
        $this->validate(['password' => ['required']]);

        if (! Hash::check($this->password, Auth::user()->password)) {
            $this->addError('password', 'The password is incorrect.');

            return;
        }

        Auth::logoutOtherDevices($this->password);

        $this->password = '';
        $this->confirmingLogout = false;

        $this->dispatch('toast', message: 'All other sessions have been revoked.');
    }

    public function sessions(): Collection
    {
        return DB::table('sessions')
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($session) {
                return (object) [
                    'id' => $session->id,
                    'ip_address' => $session->ip_address,
                    'browser' => $this->parseBrowser($session->user_agent ?? ''),
                    'platform' => $this->parsePlatform($session->user_agent ?? ''),
                    'last_activity' => Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
                    'is_current' => $session->id === session()->getId(),
                ];
            });
    }

    private function parseBrowser(string $userAgent): string
    {
        return match (true) {
            str_contains($userAgent, 'Edg') => 'Edge',
            str_contains($userAgent, 'OPR') => 'Opera',
            str_contains($userAgent, 'Chrome') => 'Chrome',
            str_contains($userAgent, 'Firefox') => 'Firefox',
            str_contains($userAgent, 'Safari') => 'Safari',
            default => 'Unknown Browser',
        };
    }

    private function parsePlatform(string $userAgent): string
    {
        return match (true) {
            str_contains($userAgent, 'iPhone') => 'iPhone',
            str_contains($userAgent, 'iPad') => 'iPad',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Mac') => 'macOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Unknown',
        };
    }

    public function render(): View
    {
        return view('livewire.account.active-sessions', [
            'sessions' => $this->sessions(),
        ]);
    }
}
