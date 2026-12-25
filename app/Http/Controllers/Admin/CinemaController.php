<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCinemaRequest;
use App\Http\Requests\Admin\UpdateCinemaRequest;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Showtime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CinemaController extends Controller
{
    public function index(): View
    {
        $cinemas = Cinema::query()
            ->withCount('rooms')
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('admin.cinemas.index', [
            'cinemas' => $cinemas,
        ]);
    }

    public function store(StoreCinemaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Cinema::create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'address' => $data['address'],
            'city' => $data['city'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);

        return redirect()
            ->route('admin.cinemas.index')
            ->with('success', 'Thêm cụm rạp mới thành công.');
    }

    public function update(UpdateCinemaRequest $request, Cinema $cinema): RedirectResponse
    {
        $data = $request->validated();

        $slug = $cinema->name !== $data['name']
            ? $this->generateUniqueSlug($data['name'], $cinema->id)
            : $cinema->slug;

        $cinema->update([
            'name' => $data['name'],
            'slug' => $slug,
            'address' => $data['address'],
            'city' => $data['city'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.cinemas.index')
            ->with('success', 'Cập nhật cụm rạp thành công.');
    }

    public function destroy(Cinema $cinema): RedirectResponse
    {
        $hasFutureShowtimes = Showtime::query()
            ->whereHas('room', fn ($q) => $q->where('cinema_id', $cinema->id))
            ->where('start_time', '>', now())
            ->where('status', '!=', ShowtimeStatus::Cancelled->value)
            ->exists();

        if ($hasFutureShowtimes) {
            return back()->with('error', 'Không thể xóa cụm rạp vì vẫn còn suất chiếu trong tương lai.');
        }

        $hasRelatedBookings = Booking::query()
            ->whereHas('showtime.room', fn ($q) => $q->where('cinema_id', $cinema->id))
            ->exists();

        if ($hasRelatedBookings) {
            return back()->with('error', 'Không thể xóa cụm rạp vì đã có đơn vé liên quan.');
        }

        $cinema->delete();

        return redirect()
            ->route('admin.cinemas.index')
            ->with('success', 'Xóa cụm rạp thành công.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Cinema::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }
}
