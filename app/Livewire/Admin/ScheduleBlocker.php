<?php

namespace App\Livewire\Admin;

use App\Models\ScheduleBlock;
use App\Models\Room;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

#[Layout('layouts.admin')]
class ScheduleBlocker extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roomFilter = '';
    public string $pendingRoomFilter = '';
    public int $perPage = 15;
    public ?int $editingBlockId = null;
    public ?int $roomId = null;
    public string $startAt = '';
    public string $endAt = '';
    public string $reason = '';

    protected $queryString = ['search', 'roomFilter', 'page'];

    protected function rules(): array
    {
        return [
            'roomId' => 'required|exists:rooms,id',
            'startAt' => 'required|date',
            'endAt' => 'required|date|after_or_equal:startAt',
            'reason' => 'required|string|max:255',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoomFilter(): void
    {
        $this->pendingRoomFilter = $this->roomFilter;
        $this->resetPage();
    }

    public function applyFilters(): void
    {
        $this->roomFilter = $this->pendingRoomFilter;
        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->editingBlockId = null;
        $this->roomId = null;
        $this->startAt = Carbon::tomorrow()->format('Y-m-d\TH:i');
        $this->endAt = Carbon::tomorrow()->addHours(4)->format('Y-m-d\TH:i');
        $this->reason = '';
    }

    public function closeModal(): void
    {
        $this->resetForm();
        $this->resetValidation();
        $this->dispatch('close-modal', name: 'blockFormModal');
    }

    public function closeConfirmDelete(): void
    {
        $this->dispatch('close-confirm-delete');
    }

    protected function authorizeManagement(): void
    {
        if (! auth()->user()?->canManageRooms()) {
            abort(403, 'Akses ditolak: Role Management hanya memiliki izin read-only untuk jadwal dan blokir slot.');
        }
    }

    public function create(): void
    {
        $this->authorizeManagement();
        $this->resetForm();
        $this->dispatch('open-modal', name: 'blockFormModal');
    }

    public function edit(int $blockId): void
    {
        $this->authorizeManagement();
        $block = ScheduleBlock::findOrFail($blockId);
        $this->editingBlockId = $block->id;
        $this->roomId = $block->room_id;
        $this->startAt = $block->start_at->format('Y-m-d\TH:i');
        $this->endAt = $block->end_at->format('Y-m-d\TH:i');
        $this->reason = $block->reason;
        $this->dispatch('open-modal', name: 'blockFormModal');
    }

    public function save(): void
    {
        $this->authorizeManagement();
        $this->validate();

        $data = [
            'room_id' => $this->roomId,
            'start_at' => Carbon::parse($this->startAt),
            'end_at' => Carbon::parse($this->endAt),
            'reason' => $this->reason,
            'blocked_by_user_id' => auth()->id(),
        ];

        if ($this->editingBlockId) {
            $block = ScheduleBlock::findOrFail($this->editingBlockId);
            $block->update($data);
            $this->dispatch('notify', type: 'success', message: 'Blokir jadwal berhasil diperbarui.');
        } else {
            ScheduleBlock::create($data);
            $this->dispatch('notify', type: 'success', message: 'Blokir jadwal berhasil ditambahkan.');
        }

        $this->resetForm();
        $this->dispatch('close-modal', name: 'blockFormModal');
        $this->search = '';
        $this->roomFilter = '';
    }

    public function confirmDelete(int $blockId): void
    {
        $this->authorizeManagement();
        $this->dispatch('confirm-delete', blockId: $blockId);
    }

    public function delete(int $blockId): void
    {
        $this->authorizeManagement();
        ScheduleBlock::findOrFail($blockId)->delete();
        $this->dispatch('notify', type: 'success', message: 'Blokir jadwal berhasil dihapus.');
        $this->dispatch('close-confirm-delete');
    }

    public function render()
    {
        $blocks = ScheduleBlock::with(['room.category'])
            ->when($this->search, fn ($q) => $q->where('reason', 'like', "%{$this->search}%"))
            ->when($this->roomFilter, fn ($q) => $q->where('room_id', $this->roomFilter))
            ->latest('start_at')
            ->paginate($this->perPage);

        $rooms = Room::with('category')->where('is_active', true)->get();

        return view('livewire.admin.schedule-blocker', [
            'blocks' => $blocks,
            'rooms' => $rooms,
        ]);
    }
}