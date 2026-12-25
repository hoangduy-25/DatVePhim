<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePriceRequest;
use App\Models\Showtime;
use App\Models\ShowtimePrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ShowtimePriceController extends Controller
{
    public function update(UpdatePriceRequest $request, Showtime $showtime): RedirectResponse
    {
        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->isPast()) {
            return back()->with('error', 'Không thể thay đổi giá vé vì suất chiếu đã bắt đầu, đã kết thúc hoặc đã hủy.');
        }

        $prices = $request->validated('prices');

        DB::transaction(function () use ($showtime, $prices): void {
            foreach (SeatType::bookableCases() as $seatType) {
                ShowtimePrice::updateOrCreate(
                    [
                        'showtime_id' => $showtime->id,
                        'seat_type' => $seatType->value,
                    ],
                    [
                        'price' => (int) $prices[$seatType->value],
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.showtimes.index', ['date' => $showtime->start_time->toDateString()])
            ->with('success', 'Cập nhật bảng giá vé suất chiếu thành công.');
    }
}
