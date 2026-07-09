<?php

namespace App\Livewire;

use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();

        return view('livewire.dashboard', [
            'greeting' => $this->greeting(),
            'recentSites' => $user->sites()->latest('deployed_at')->take(5)->get(),
        ]);
    }

    private function greeting(): string
    {
        return match (true) {
            Carbon::now()->hour < 10 => 'God morgen',
            Carbon::now()->hour < 18 => 'Hej',
            default => 'God aften',
        };
    }
}
