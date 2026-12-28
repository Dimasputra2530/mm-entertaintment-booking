<?php

namespace App\Livewire\Admin;

use App\Models\Room;
use App\Models\Gallery;
use App\Models\RoomCategory;
use App\Models\Facility;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class RoomManager extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $categoryFilter = '';
    public string $pendingCategoryFilter = '';
    public int $perPage = 15;
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $deletingRoomId = null;
    public ?int $editingRoomId = null;
    public string $name = '';
    public string $code = '';
    public ?int $roomCategoryId = null;
    public int $capacityMin = 1;
    public int $capacityMax = 10;
    public int $basePrice = 500000;
    public ?float $sizeSqm = null;
    public string $description = '';
    public bool $isActive = true;
    public array $selectedFacilities = [];
    public $thumbnail = null;
    public $galleryFiles = [];
    public ?string $existingThumbnail = null;
    public array $existingGalleries = [];
    public array $deletedGalleryIds = [];

    protected $queryString = ['search', 'categoryFilter', 'page'];

    protected function rules(): array
    {
        return [
            'name'                => 'required|string|max:255',
            'roomCategoryId'      => 'required|exists:room_categories,id',
            'capacityMin'         => 'required|integer|min:1',
            'capacityMax'         => 'required|integer|min:1|gte:capacityMin',
            'basePrice'           => 'required|integer|min:0',
            'sizeSqm'             => 'nullable|numeric|min:0',
            'description'         => 'nullable|string',
            'isActive'            => 'boolean',
            'selectedFacilities'  => 'array',
            'selectedFacilities.*' => 'exists:facilities,id',
            'thumbnail'           => 'nullable|image|max:4096',
            'galleryFiles.*'      => 'nullable|image|max:4096',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $this->categoryFilter = $this->pendingCategoryFilter;
        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->editingRoomId      = null;
        $this->name               = '';
        $this->code               = '';
        $this->roomCategoryId     = RoomCategory::first()?->id ?? null;
        $this->capacityMin        = 1;
        $this->capacityMax        = 10;
        $this->basePrice          = 500000;
        $this->sizeSqm            = null;
        $this->description        = '';
        $this->isActive           = true;
        $this->selectedFacilities = [];
        $this->thumbnail          = null;
        $this->galleryFiles       = [];
        $this->existingThumbnail  = null;
        $this->existingGalleries  = [];
        $this->deletedGalleryIds  = [];
    }

    protected function authorizeManagement(): void
    {
        if (! auth()->user()?->canManageRooms()) {
            abort(403, 'Akses ditolak: Role Management hanya memiliki izin read-only untuk data ruangan.');
        }
    }

    public function create(): void
    {
        $this->authorizeManagement();
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $roomId): void
    {
        $this->authorizeManagement();
        $room = Room::with(['facilities', 'galleries'])->findOrFail($roomId);

        $this->editingRoomId      = $room->id;
        $this->name               = $room->name;
        $this->code               = $room->code;
        $this->roomCategoryId     = $room->room_category_id;
        $this->capacityMin        = $room->capacity_min ?? 1;
        $this->capacityMax        = $room->capacity_max;
        $this->basePrice          = $room->base_price;
        $this->sizeSqm            = $room->size_sqm ? (float) $room->size_sqm : null;
        $this->description        = $room->description ?? '';
        $this->isActive           = (bool) $room->is_active;
        $this->selectedFacilities = $room->facilities->pluck('id')->toArray();
        $this->thumbnail          = null;
        $this->galleryFiles       = [];
        $this->existingThumbnail  = $room->thumbnail;
        $this->deletedGalleryIds  = [];

        $this->existingGalleries = $room->galleries->map(fn ($g) => [
            'id'       => $g->id,
            'url'      => $g->imageUrl(),
            'caption'  => $g->caption ?? '',
            'order_no' => $g->order_no,
        ])->toArray();

        $this->showModal = true;
    }

    public function removeExistingGallery(int $galleryId): void
    {
        $this->authorizeManagement();
        $this->deletedGalleryIds[] = $galleryId;
        $this->existingGalleries = array_values(
            array_filter($this->existingGalleries, fn ($g) => $g['id'] !== $galleryId)
        );
    }

    public function removeThumbnail(): void
    {
        $this->authorizeManagement();
        $this->existingThumbnail = null;
        $this->thumbnail = null;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function save(): void
    {
        $this->authorizeManagement();
        $this->validate();
        $thumbnailPath = $this->existingThumbnail;
        if ($this->thumbnail) {
            if ($thumbnailPath && !filter_var($thumbnailPath, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $this->thumbnail->store('rooms/thumbnails', 'public');
        }

        $data = [
            'name'             => $this->name,
            'room_category_id' => $this->roomCategoryId,
            'capacity_min'     => $this->capacityMin,
            'capacity_max'     => $this->capacityMax,
            'base_price'       => $this->basePrice,
            'size_sqm'         => $this->sizeSqm,
            'description'      => $this->description,
            'is_active'        => $this->isActive,
            'thumbnail'        => $thumbnailPath,
        ];

        if ($this->editingRoomId) {
            $room = Room::findOrFail($this->editingRoomId);
            $room->update($data);
            $room->facilities()->sync($this->selectedFacilities);
            if ($this->deletedGalleryIds) {
                $toDelete = Gallery::whereIn('id', $this->deletedGalleryIds)
                    ->where('room_id', $room->id)->get();
                foreach ($toDelete as $g) {
                    if (!filter_var($g->image_url, FILTER_VALIDATE_URL)) {
                        Storage::disk('public')->delete($g->image_url);
                    }
                    $g->delete();
                }
            }

            $this->dispatch('notify', type: 'success', message: 'Ruangan berhasil diperbarui.');
        } else {
            $data['code'] = 'RM-' . strtoupper(Str::random(5));
            $room = Room::create($data);
            $room->facilities()->sync($this->selectedFacilities);
            $this->dispatch('notify', type: 'success', message: 'Ruangan berhasil ditambahkan.');
        }
        $lastOrder = $room->galleries()->max('order_no') ?? 0;
        foreach ($this->galleryFiles as $i => $file) {
            $path = $file->store('rooms/galleries', 'public');
            Gallery::create([
                'room_id'   => $room->id,
                'image_url' => $path,
                'caption'   => '',
                'order_no'  => $lastOrder + $i + 1,
            ]);
        }

        $this->closeModal();
        $this->resetPage();
        $this->search = '';
        $this->categoryFilter = '';
    }

    public function toggleActive(int $roomId): void
    {
        $this->authorizeManagement();
        $room = Room::findOrFail($roomId);
        $room->update(['is_active' => ! $room->is_active]);
        $statusText = $room->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('notify', type: 'success', message: "Ruangan {$room->name} berhasil {$statusText}.");
    }

    public function confirmDelete(int $roomId): void
    {
        $this->authorizeManagement();
        $this->deletingRoomId = $roomId;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->deletingRoomId = null;
        $this->showDeleteModal = false;
    }

    public function deleteRoom(): void
    {
        $this->authorizeManagement();
        if (! $this->deletingRoomId) {
            return;
        }

        $room = Room::with('galleries')->findOrFail($this->deletingRoomId);
        $name = $room->name;
        if ($room->thumbnail && !filter_var($room->thumbnail, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($room->thumbnail);
        }
        foreach ($room->galleries as $g) {
            if (!filter_var($g->image_url, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($g->image_url);
            }
        }

        $room->delete();

        $this->dispatch('notify', type: 'success', message: "Ruangan {$name} berhasil dihapus.");
        $this->cancelDelete();
        $this->resetPage();
    }

    public function render()
    {
        $rooms = Room::with(['category', 'facilities'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('room_category_id', $this->categoryFilter))
            ->latest()
            ->paginate($this->perPage);

        $categories = RoomCategory::where('is_active', true)->get();
        $facilities  = Facility::all();

        return view('livewire.admin.room-manager', [
            'rooms'      => $rooms,
            'categories' => $categories,
            'facilities' => $facilities,
        ]);
    }
}
