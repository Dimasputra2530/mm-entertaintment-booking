<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class CustomerManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDir = 'desc';
    public int $perPage = 15;

    protected $queryString = ['search', 'sortBy', 'sortDir', 'page'];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sort(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDir = 'asc';
        }
        $this->resetPage();
    }

    public function exportCsv()
    {
        $users = User::where('role', UserRole::CUSTOMER)
            ->with('customer.bookings')
            ->when($this->search, fn ($q) =>
                $q->where(fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%"))
            )
            ->orderBy($this->sortBy, $this->sortDir)
            ->get();

        $filename = 'customers-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Nama', 'Email', 'Telepon', 'Total Booking', 'Terdaftar']);

            foreach ($users as $user) {
                $bookingCount = $user->customer?->bookings->count() ?? 0;
                fputcsv($handle, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone ?? '-',
                    $bookingCount,
                    $user->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $users = User::where('role', UserRole::CUSTOMER)
            ->with('customer.bookings')
            ->when($this->search, fn ($q) =>
                $q->where(fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%"))
            )
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate($this->perPage);

        $stats = [
            'total_customers' => User::where('role', UserRole::CUSTOMER)->count(),
            'active_customers' => User::where('role', UserRole::CUSTOMER)
                ->whereHas('customer.bookings', fn ($q) => $q->whereIn('status', ['Dikonfirmasi', 'Menunggu Pembayaran']))
                ->count(),
            'total_bookings' => Booking::count(),
        ];

        return view('livewire.admin.customer-manager', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }
}
