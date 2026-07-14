<?php

namespace App\Livewire\Sites;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DeploymentsList extends Component
{
    use WithPagination;

    public string $site;

    private function allDeployments(): array
    {
        return [
            ['status' => 'success', 'release' => '20260709091403', 'current' => true,  'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '42s',    'time' => '2026-07-09 09:14:03'],
            ['status' => 'success', 'release' => '20260708165211', 'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '38s',    'time' => '2026-07-08 16:52:11'],
            ['status' => 'failed',  'initiator' => ['name' => 'GitHub Actions',     'icon' => 'si-github'],      'duration' => '1m 12s', 'time' => '2026-07-08 11:30:44'],
            ['status' => 'success', 'release' => '20260707140729', 'initiator' => ['name' => 'GitHub Actions',     'icon' => 'si-github'],      'duration' => '55s',    'time' => '2026-07-07 14:07:29'],
            ['status' => 'success', 'release' => '20260706104118', 'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '1m 03s', 'time' => '2026-07-06 10:41:18'],
            ['status' => 'success', 'release' => '20260705083301', 'initiator' => ['name' => 'GitHub Actions',     'icon' => 'si-github'],      'duration' => '1m 22s', 'time' => '2026-07-05 08:33:01'],
            ['status' => 'failed',  'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '27s',    'time' => '2026-07-04 14:20:55'],
            ['status' => 'success', 'initiator' => ['name' => 'System', 'type' => 'system'],                     'duration' => '49s',    'time' => '2026-07-03 11:05:39'],
            ['status' => 'success', 'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '1m 08s', 'time' => '2026-07-02 09:47:22'],
            ['status' => 'success', 'initiator' => ['name' => 'System', 'type' => 'system'],                     'duration' => '35s',    'time' => '2026-07-01 16:11:44'],
            ['status' => 'failed',  'initiator' => ['name' => 'GitHub Actions',     'icon' => 'si-github'],      'duration' => '2m 01s', 'time' => '2026-06-30 10:58:17'],
            ['status' => 'success', 'initiator' => ['name' => 'Jesper Kristiansen', 'email' => 'jk@nomilk.dk'], 'duration' => '41s',    'time' => '2026-06-29 13:30:09'],
        ];
    }

    public function render(): View
    {
        $perPage = 10;
        $page = $this->getPage();
        $all = collect($this->allDeployments());

        $deployments = new LengthAwarePaginator(
            $all->slice(($page - 1) * $perPage, $perPage)->values(),
            $all->count(),
            $perPage,
            $page,
            ['path' => request()->url()],
        );

        $authUser = auth()->user();
        $userAvatar = $authUser && $authUser->avatar && $authUser->avatar_source === 'upload'
            ? Storage::url($authUser->avatar)
            : null;
        $userColor = $authUser->avatar_color ?? 'zinc-600';

        return view('livewire.sites.deployments-list', compact('deployments', 'userAvatar', 'userColor'));
    }
}
