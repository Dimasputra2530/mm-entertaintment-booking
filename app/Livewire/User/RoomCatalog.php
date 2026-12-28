<?php

namespace App\Livewire\User;

use App\Models\Room;
use App\Models\RoomCategory;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class RoomCatalog extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url(as: 'category')]
    public string $categoryFilter = 'all';

    #[Url]
    public string $capacityFilter = 'all';

    #[Url]
    public string $priceFilter = 'all';

    #[Url]
    public string $sortFilter = 'popular';

    public int $perPage = 9;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCapacityFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPriceFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSortFilter(): void
    {
        $this->resetPage();
    }

    public function getCategoriesProperty()
    {
        return RoomCategory::where('is_active', true)->get();
    }

    public function setCategoryFilter(string $slug): void
    {
        $this->categoryFilter = $this->normalizeCategorySlug($slug);
        $this->resetPage();
    }

    public function normalizeCategorySlug(string $slug): string
    {
        return match (strtolower(trim($slug))) {
            'hall', 'event', 'event-hall' => 'event-hall',
            'meeting', 'meeting-room' => 'meeting-room',
            'guesthouse', 'guest', 'guest-house' => 'guest-house',
            'all', '' => 'all',
            default => $slug,
        };
    }

    public function getFacilityIcon(string $name): string
    {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'wifi') || str_contains($n, 'wi-fi') => 'wifi',
            str_contains($n, 'ac') || str_contains($n, 'air condition') => 'snowflake',
            str_contains($n, 'sound') || str_contains($n, 'audio') || str_contains($n, 'speaker') => 'volume-high',
            str_contains($n, 'proyektor') || str_contains($n, 'projector') => 'video',
            str_contains($n, 'catering') || str_contains($n, 'katering') => 'utensils',
            str_contains($n, 'parkir') || str_contains($n, 'parking') => 'square-parking',
            str_contains($n, 'lcd') || str_contains($n, 'led') || str_contains($n, 'display') || str_contains($n, 'tv') => 'tv',
            str_contains($n, 'whiteboard') || str_contains($n, 'papan') => 'chalkboard-user',
            str_contains($n, 'genset') => 'bolt-lightning',
            str_contains($n, 'rias') || str_contains($n, 'lounge') || str_contains($n, 'vip') => 'user-tie',
            str_contains($n, 'shower') || str_contains($n, 'mandi') || str_contains($n, 'water heater') => 'shower',
            str_contains($n, 'sarapan') || str_contains($n, 'breakfast') || str_contains($n, 'coffee') => 'mug-hot',
            str_contains($n, 'bed') || str_contains($n, 'kasur') => 'bed',
            str_contains($n, 'kitchen') || str_contains($n, 'dapur') || str_contains($n, 'kulkas') || str_contains($n, 'pantry') => 'kitchen-set',
            str_contains($n, 'living') || str_contains($n, 'sofa') || str_contains($n, 'keluarga') => 'couch',
            str_contains($n, 'panggung') || str_contains($n, 'stage') => 'person-booth',
            default => 'circle-check',
        };
    }

    public function getFacilityColor(string $name): string
    {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'wifi') || str_contains($n, 'wi-fi') => 'text-emerald-500',
            str_contains($n, 'ac') || str_contains($n, 'air condition') => 'text-cyan-500',
            str_contains($n, 'sound') || str_contains($n, 'audio') => 'text-mm-blue',
            str_contains($n, 'proyektor') || str_contains($n, 'projector') => 'text-indigo-500',
            str_contains($n, 'catering') || str_contains($n, 'sarapan') || str_contains($n, 'coffee') => 'text-amber-500',
            str_contains($n, 'parkir') => 'text-slate-500',
            str_contains($n, 'lcd') || str_contains($n, 'led') || str_contains($n, 'tv') => 'text-purple-500',
            str_contains($n, 'whiteboard') => 'text-slate-600',
            str_contains($n, 'genset') => 'text-amber-600',
            str_contains($n, 'rias') || str_contains($n, 'vip') => 'text-pink-500',
            str_contains($n, 'shower') || str_contains($n, 'water heater') => 'text-blue-500',
            str_contains($n, 'bed') => 'text-pink-600',
            str_contains($n, 'kitchen') || str_contains($n, 'kulkas') => 'text-orange-500',
            str_contains($n, 'living') || str_contains($n, 'sofa') => 'text-purple-600',
            default => 'text-emerald-500',
        };
    }

    public function getFilteredRoomsProperty()
    {
        $query = Room::with(['category', 'packages', 'facilities'])
            ->withCount('publishedReviews')
            ->withAvg('publishedReviews', 'rating')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true));

        if (!empty(trim($this->search))) {
            $searchTerm = trim($this->search);
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $normalizedCategory = $this->normalizeCategorySlug($this->categoryFilter);
        if ($normalizedCategory !== 'all') {
            $query->whereHas('category', function ($q) use ($normalizedCategory) {
                $q->where('slug', $normalizedCategory)
                  ->orWhere('slug', str_replace('-', '', $normalizedCategory));
            });
        }

        if ($this->capacityFilter !== 'all') {
            match ($this->capacityFilter) {
                'small' => $query->where('capacity_max', '<=', 30),
                'medium' => $query->whereBetween('capacity_max', [31, 150]),
                'large' => $query->where('capacity_max', '>=', 151),
                default => null,
            };
        }

        if ($this->priceFilter !== 'all') {
            match ($this->priceFilter) {
                'under1m' => $query->where('base_price', '<', 1000000),
                '1m-5m' => $query->whereBetween('base_price', [1000000, 5000000]),
                'above5m' => $query->where('base_price', '>', 5000000),
                default => null,
            };
        }

        match ($this->sortFilter) {
            'price-asc' => $query->orderBy('base_price', 'asc'),
            'price-desc' => $query->orderBy('base_price', 'desc'),
            'capacity-desc' => $query->orderBy('capacity_max', 'desc'),
            default => $query->orderBy('id', 'asc'),
        };

        return $query->paginate($this->perPage);
    }

    public function getCategoryCountsProperty()
    {
        $counts = [
            'all' => Room::where('is_active', true)->count(),
            'event-hall' => Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['event-hall', 'hall']))->where('is_active', true)->count(),
            'meeting-room' => Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['meeting-room', 'meeting']))->where('is_active', true)->count(),
            'guest-house' => Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['guest-house', 'guesthouse']))->where('is_active', true)->count(),
        ];
        $counts['hall'] = $counts['event-hall'];
        $counts['meeting'] = $counts['meeting-room'];
        $counts['guesthouse'] = $counts['guest-house'];

        return $counts;
    }

    public function getCategoryMinPricesProperty(): array
    {
        $prices = [];

        $hallPrice = Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['event-hall', 'hall']))
            ->where('is_active', true)
            ->min('base_price');
        $prices['event-hall'] = $hallPrice ?? 3000000;

        $meetingPrice = Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['meeting-room', 'meeting']))
            ->where('is_active', true)
            ->min('base_price');
        $prices['meeting-room'] = $meetingPrice ?? 500000;

        $guestHousePrice = Room::whereHas('category', fn ($q) => $q->whereIn('slug', ['guest-house', 'guesthouse']))
            ->where('is_active', true)
            ->min('base_price');
        $prices['guest-house'] = $guestHousePrice ?? 350000;

        return $prices;
    }

    public function render()
    {
        return view('livewire.user.room-catalog', [
            'rooms' => $this->filteredRooms,
            'categories' => $this->categories,
            'categoryCounts' => $this->categoryCounts,
            'activeCategory' => $this->normalizeCategorySlug($this->categoryFilter),
            'categoryMinPrices' => $this->categoryMinPrices,
        ]);
    }
}
