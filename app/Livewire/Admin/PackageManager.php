<?php

namespace App\Livewire\Admin;

use App\Models\Package;
use App\Models\RoomCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class PackageManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $typeFilter = '';
    public string $pendingCategoryFilter = '';
    public string $pendingTypeFilter = '';
    public int $perPage = 15;
    public ?int $editingPackageId = null;
    public string $name = '';
    public ?int $roomCategoryId = null;
    public string $type = 'addon'; // addon, decoration, catering, equipment, etc.
    public string $unit = 'paket';
    public int $price = 0;
    public string $description = '';
    public bool $isActive = true;

    protected $queryString = ['search', 'categoryFilter', 'typeFilter', 'page'];

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'roomCategoryId' => 'required|exists:room_categories,id',
            'type' => 'required|string|max:50',
            'unit' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'isActive' => 'boolean',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->pendingCategoryFilter = $this->categoryFilter;
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->pendingTypeFilter = $this->typeFilter;
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $this->categoryFilter = $this->pendingCategoryFilter;
        $this->typeFilter = $this->pendingTypeFilter;
        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->editingPackageId = null;
        $this->name = '';
        $this->roomCategoryId = null;
        $this->type = 'addon';
        $this->unit = 'paket';
        $this->price = 0;
        $this->description = '';
        $this->isActive = true;
    }

    public function closeModal(): void
    {
        $this->resetForm();
        $this->resetValidation();
        $this->dispatch('close-modal', name: 'packageFormModal');
    }

    public function closeConfirmDelete(): void
    {
        $this->dispatch('close-confirm-delete');
    }

    protected function authorizeManagement(): void
    {
        if (! auth()->user()?->canManagePricing()) {
            abort(403, 'Akses ditolak: Role Management hanya memiliki izin read-only untuk data paket harga.');
        }
    }

    public function create(): void
    {
        $this->authorizeManagement();
        $this->resetForm();
        $this->dispatch('open-modal', name: 'packageFormModal');
    }

    public function edit(int $packageId): void
    {
        $this->authorizeManagement();
        $package = Package::findOrFail($packageId);
        $this->editingPackageId = $package->id;
        $this->name = $package->name;
        $this->roomCategoryId = $package->room_category_id;
        $this->type = $package->type;
        $this->unit = $package->unit;
        $this->price = $package->price;
        $this->description = $package->description;
        $this->isActive = $package->is_active;
        $this->dispatch('open-modal', name: 'packageFormModal');
    }

    public function save(): void
    {
        $this->authorizeManagement();
        $this->validate();

        $data = [
            'name' => $this->name,
            'room_category_id' => $this->roomCategoryId,
            'type' => $this->type,
            'unit' => $this->unit,
            'price' => $this->price,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];

        if ($this->editingPackageId) {
            $package = Package::findOrFail($this->editingPackageId);
            $package->update($data);
            $this->dispatch('notify', type: 'success', message: 'Paket berhasil diperbarui.');
        } else {
            Package::create($data);
            $this->dispatch('notify', type: 'success', message: 'Paket berhasil ditambahkan.');
        }

        $this->resetForm();
        $this->dispatch('close-modal', name: 'packageFormModal');
    }

    public function confirmDelete(int $packageId): void
    {
        $this->authorizeManagement();
        $this->dispatch('confirm-delete', packageId: $packageId);
    }

    public function delete(int $packageId): void
    {
        $this->authorizeManagement();
        Package::findOrFail($packageId)->delete();
        $this->dispatch('notify', type: 'success', message: 'Paket berhasil dihapus.');
        $this->dispatch('close-confirm-delete');
    }

    public function toggleActive(int $packageId): void
    {
        $this->authorizeManagement();
        $package = Package::findOrFail($packageId);
        $package->update(['is_active' => !$package->is_active]);
        $this->dispatch('notify', type: 'success', message: 'Status paket diperbarui.');
    }

    public function render()
    {
        $packages = Package::with('category')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('room_category_id', $this->categoryFilter))
            ->when($this->typeFilter, fn ($q) => $q->where('type', $this->typeFilter))
            ->latest()
            ->paginate($this->perPage);

        $categories = RoomCategory::where('is_active', true)->get();
        $types = Package::select('type')->distinct()->pluck('type')->filter()->values();

        return view('livewire.admin.package-manager', [
            'packages' => $packages,
            'categories' => $categories,
            'types' => $types,
        ]);
    }
}