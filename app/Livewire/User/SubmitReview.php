<?php

namespace App\Livewire\User;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Review;
use Livewire\Attributes\On;
use Livewire\Component;

class SubmitReview extends Component
{
    public int $bookingId = 0;
    public int $roomId = 0;
    public string $roomName = '';
    public int $rating = 0;
    public string $comment = '';
    public bool $showModal = false;
    public bool $submitting = false;
    public ?string $error = null;
    public ?string $initialBookingCode = null;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:500',
    ];

    #[On('open-review-modal')]
    public function open(int $bookingId, int $roomId): void
    {
        $this->resetFields();
        $this->bookingId = $bookingId;
        $this->roomId = $roomId;
        $booking = Booking::with('customer', 'room')->find($bookingId);
        $this->initialBookingCode = $booking?->booking_code;
        $this->roomName = $booking?->room->name ?? '';
        $this->showModal = true;
        $this->error = null;
    }

    public function bootAutoOpen(?int $autoBookingId = null): void
    {
        if ($autoBookingId && ! $this->showModal) {
            $this->bookingId = $autoBookingId;
            $booking = Booking::with('room')->find($autoBookingId);
            if ($booking) {
                $this->roomId = $booking->room_id;
                $this->initialBookingCode = $booking->booking_code;
                $this->roomName = $booking->room->name ?? '';
                $this->showModal = true;
            }
        }
    }

    public function mount(?int $bookingId = null): void
    {
        if ($bookingId) {
            $this->bookingId = $bookingId;
            $booking = Booking::with('customer', 'room')->find($bookingId);
            if ($booking) {
                $this->roomId = $booking->room_id;
                $this->initialBookingCode = $booking->booking_code;
                $this->roomName = $booking->room->name ?? '';
                $this->showModal = true;
            }
        }
    }

    public function closeModal(): void
    {
        $this->close();
    }

    public function close(): void
    {
        $this->showModal = false;
        $this->resetFields();
    }

    public function resetFields(): void
    {
        $this->rating = 0;
        $this->comment = '';
        $this->error = null;
    }

    public function setRating(int $rating): void
    {
        if ($rating >= 1 && $rating <= 5) {
            $this->rating = $rating;
        }
    }

    public function submit(): void
    {
        if (!auth()->check()) {
            $this->dispatch('notify', type: 'error', message: 'Anda harus login untuk memberikan ulasan.');
            return;
        }

        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->error = $e->getMessage();
            return;
        }

        $booking = Booking::with('customer')
            ->where('id', $this->bookingId)
            ->first();

        if (!$booking) {
            $this->error = 'Booking tidak ditemukan.';
            return;
        }

        $existing = Review::where('booking_id', $this->bookingId)->first();
        if ($existing) {
            $this->error = 'Anda sudah pernah memberikan ulasan untuk booking ini.';
            return;
        }

        $customerId = optional($booking->customer)->id ?? auth()->user()->customer?->id ?? 0;

        if (!$customerId) {
            $this->error = 'Data pelanggan tidak ditemukan.';
            return;
        }

        $this->submitting = true;

        try {
            Review::create([
                'booking_id' => $this->bookingId,
                'customer_id' => $customerId,
                'rating' => $this->rating,
                'comment' => trim($this->comment) ?: null,
                'is_published' => false,
            ]);

            $this->dispatch('reviewSubmitted');
            $this->dispatch('notify', type: 'success', message: 'Terima kasih! Ulasan Anda telah dikirim dan akan dipublikasikan setelah moderator meninjau.');
            $this->close();
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'Gagal menyimpan ulasan. Silakan coba lagi.';
        } finally {
            $this->submitting = false;
        }
    }

    public function render()
    {
        return view('livewire.user.submit-review');
    }
}
