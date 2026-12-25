<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Room;
use App\Models\Showtime;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Cinema $cinema): View
    {
        $rooms = $cinema->rooms()
            ->withCount([
                'seats' => fn ($q) => $q->where('seat_type', '!=', SeatType::Aisle->value),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.rooms.index', [
            'cinema' => $cinema,
            'rooms' => $rooms,
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $room = Room::create([
            'cinema_id' => $data['cinema_id'],
            'name' => $data['name'],
            'room_type' => $data['room_type'],
            'total_rows' => 0,
            'total_cols' => 0,
            'status' => $data['status'] ?? 'active',
        ]);

        return redirect()
            ->route('admin.seats.index', $room)
            ->with('success', 'Thêm phòng chiếu thành công. Hãy thiết lập sơ đồ ghế cho phòng này.');
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $data = $request->validated();

        $room->update([
            'name' => $data['name'],
            'room_type' => $data['room_type'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.rooms.index', $room->cinema_id)
            ->with('success', 'Cập nhật thông tin phòng chiếu thành công.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $hasFutureShowtimes = Showtime::query()
            ->where('room_id', $room->id)
            ->where('start_time', '>', now())
            ->where('status', '!=', ShowtimeStatus::Cancelled->value)
            ->exists();

        if ($hasFutureShowtimes) {
            return back()->with('error', 'Không thể xóa phòng chiếu vì vẫn còn suất chiếu trong tương lai.');
        }

        $hasRelatedBookings = Booking::query()
            ->whereHas('showtime', fn ($q) => $q->where('room_id', $room->id))
            ->exists();

        if ($hasRelatedBookings) {
            return back()->with('error', 'Không thể xóa phòng chiếu vì đã có đơn vé liên quan.');
        }

        $cinemaId = $room->cinema_id;
        $room->delete();

        return redirect()
            ->route('admin.rooms.index', $cinemaId)
            ->with('success', 'Xóa phòng chiếu và sơ đồ ghế thành công.');
    }
}
