<?php

namespace App\Livewire\Admin;

use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ReviewManager extends Component
{
    use WithPagination;

    public string $statusFilter = 'pending'; // pending, published
    public int $perPage = 15;

    protected $queryString = ['statusFilter', 'page'];

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $reviews = Review::with(['booking.customer', 'booking.room.category'])
            ->when($this->statusFilter === 'pending', fn ($q) => $q->where('is_published', false))
            ->when($this->statusFilter === 'published', fn ($q) => $q->where('is_published', true))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.review-manager', [
            'reviews' => $reviews,
        ]);
    }

    public function approve(int $reviewId): void
    {
        abort_unless(auth()->user()?->canManageReviews(), 403);
        $review = Review::findOrFail($reviewId);
        $review->update(['is_published' => true]);
        $this->statusFilter = 'published';
        $this->resetPage();
        $this->dispatch('notify', type: 'success', message: 'Ulasan dipublikasikan');
    }

    public function reject(int $reviewId): void
    {
        abort_unless(auth()->user()?->canManageReviews(), 403);
        $review = Review::findOrFail($reviewId);
        $review->update(['is_published' => false]);
        $this->dispatch('notify', type: 'success', message: 'Ulasan ditolak/diarsipkan');
    }

    public function delete(int $reviewId): void
    {
        abort_unless(auth()->user()?->canManageReviews(), 403);
        $review = Review::findOrFail($reviewId);
        $review->delete();
        $this->dispatch('notify', type: 'success', message: 'Ulasan dihapus permanen');
    }
}