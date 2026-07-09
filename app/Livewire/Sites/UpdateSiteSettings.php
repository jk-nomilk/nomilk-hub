<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateSiteSettings extends Component
{
    use WithFileUploads;

    public Site $site;

    public string $color = '';

    public string $iconSource = 'color';

    public $iconImage;

    public bool $pendingRemoveIcon = false;

    public int $uploadKey = 0;

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->color = $this->site->color;
        $this->iconSource = $this->site->icon_source;
    }

    public function clearForm(): void
    {
        $this->color = $this->site->color;
        $this->iconSource = $this->site->icon_source;
        $this->iconImage = null;
        $this->pendingRemoveIcon = false;
        $this->uploadKey++;
    }

    public function clearIconImage(): void
    {
        $this->iconImage = null;
        $this->uploadKey++;
    }

    public function removeIcon(): void
    {
        $this->pendingRemoveIcon = true;
    }

    public function save(): void
    {
        $data = [
            'color' => $this->color,
            'icon_source' => $this->iconSource,
        ];

        if ($this->iconSource === 'upload') {
            if ($this->pendingRemoveIcon) {
                if ($this->site->icon_image) {
                    Storage::disk('public')->delete($this->site->icon_image);
                }
                $data['icon_image'] = null;
                $this->pendingRemoveIcon = false;
            } elseif ($this->iconImage) {
                $this->validate(['iconImage' => 'image|max:2048']);

                if ($this->site->icon_image) {
                    Storage::disk('public')->delete($this->site->icon_image);
                }

                $data['icon_image'] = $this->iconImage->store('site-icons', 'public');
                $this->iconImage = null;
                $this->uploadKey++;
            }
        } else {
            if ($this->site->icon_image) {
                Storage::disk('public')->delete($this->site->icon_image);
            }
            $data['icon_image'] = null;
        }

        $this->site->update($data);

        $this->dispatch('toast', message: 'Settings saved.');
        $this->dispatch('site-icon-updated', color: $this->color, iconUrl: $this->site->fresh()->iconUrl());
    }

    public function render(): View
    {
        return view('livewire.sites.update-site-settings');
    }
}
