<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent;
use App\Models\SiteGallery;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class ContentManager extends Component
{
    use WithFileUploads;

    public string $activeSection = 'tentang';
    public array $sections = [];
    public $sectionImage;
    public array $galleryImages = [];
    public string $galleryCaption = '';

    public function mount(): void
    {
        $this->loadSections();
    }

    public function selectSection(string $section): void
    {
        if (array_key_exists($section, $this->sectionDefaults())) {
            $this->activeSection = $section;
        }
    }

    protected function authorizeAdmin(): void
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya Super Admin dan Admin Operasional yang dapat mengelola konten.');
        }
    }

    public function saveSection(): void
    {
        $this->authorizeAdmin();
        $this->validate([
            "sections.{$this->activeSection}.title" => 'required|string|max:255',
            "sections.{$this->activeSection}.description" => 'nullable|string|max:5000',
            'sectionImage' => 'nullable|image|max:4096',
        ]);

        $content = SiteContent::firstOrNew(['section' => $this->activeSection]);
        $fields = $this->sections[$this->activeSection];
        $data = $fields['data'] ?? [];

        if ($this->activeSection === 'kontak') {
            $data = [
                'phone' => trim($data['phone'] ?? ''),
                'email' => trim($data['email'] ?? ''),
                'address' => trim($data['address'] ?? ''),
                'whatsapp' => trim($data['whatsapp'] ?? ''),
            ];
        }

        if ($this->sectionImage) {
            if ($content->image_path) {
                Storage::disk('public')->delete($content->image_path);
            }
            $content->image_path = $this->sectionImage->store('site-content', 'public');
        }

        $content->fill([
            'title' => $fields['title'],
            'description' => $fields['description'],
            'data' => $data,
        ])->save();

        $this->sectionImage = null;
        $this->loadSections();
        $this->dispatch('notify', type: 'success', message: 'Konten berhasil disimpan.');
    }

    public function saveGallery(): void
    {
        $this->authorizeAdmin();
        $this->validate([
            'galleryImages' => 'required|array|min:1',
            'galleryImages.*' => 'image|max:4096',
            'galleryCaption' => 'nullable|string|max:255',
        ]);

        $nextOrder = (int) SiteGallery::max('sort_order') + 1;
        foreach ($this->galleryImages as $image) {
            SiteGallery::create([
                'image_path' => $image->store('site-gallery', 'public'),
                'caption' => $this->galleryCaption ?: null,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
        }

        $this->reset(['galleryImages', 'galleryCaption']);
        $this->dispatch('notify', type: 'success', message: 'Gambar galeri berhasil ditambahkan.');
    }

    public function deleteGallery(int $galleryId): void
    {
        $this->authorizeAdmin();
        $gallery = SiteGallery::findOrFail($galleryId);
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();
        $this->dispatch('notify', type: 'success', message: 'Gambar galeri berhasil dihapus.');
    }

    protected function sectionDefaults(): array
    {
        return [
            'tentang' => ['title' => 'Tentang Kami', 'description' => '', 'data' => []],
            'layanan' => ['title' => 'Layanan Kami', 'description' => '', 'data' => []],
            'galeri' => ['title' => 'Galeri Kami', 'description' => '', 'data' => []],
            'kontak' => [
                'title' => 'Hubungi Kami',
                'description' => '',
                'data' => ['phone' => '', 'email' => '', 'address' => '', 'whatsapp' => ''],
            ],
        ];
    }

    private function loadSections(): void
    {
        $defaults = $this->sectionDefaults();
        $stored = SiteContent::whereIn('section', array_keys($defaults))->get()->keyBy('section');

        foreach ($defaults as $section => $default) {
            $content = $stored->get($section);
            $this->sections[$section] = [
                'title' => $content?->title ?: $default['title'],
                'description' => $content?->description ?: $default['description'],
                'data' => array_merge($default['data'], $content?->data ?? []),
                'image_path' => $content?->image_path,
            ];
        }
    }

    public function render()
    {
        return view('livewire.admin.content-manager', [
            'galleries' => SiteGallery::orderBy('sort_order')->get(),
        ]);
    }
}
