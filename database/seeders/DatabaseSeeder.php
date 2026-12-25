<?php

namespace Database\Seeders;

use App\Enums\AgeRating;
use App\Enums\BookingStatus;
use App\Enums\ComboStatus;
use App\Enums\DiscountType;
use App\Enums\Gender;
use App\Enums\MovieStatus;
use App\Enums\PaymentMethod;
use App\Enums\RefundStatus;
use App\Enums\RoomType;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Booking;
use App\Models\BookingCombo;
use App\Models\BookingSeat;
use App\Models\Cinema;
use App\Models\Combo;
use App\Models\Movie;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\RefundRequest;
use App\Models\Review;
use App\Models\Room;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\ShowtimePrice;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Quản trị viên PTFilm',
                'email' => 'admin@ptfilm.vn',
                'phone' => '0901000001',
                'date_of_birth' => '1998-05-10',
                'gender' => Gender::Male,
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'security_question' => 'Tên trường tiểu học đầu tiên của bạn là gì?',
                'security_answer_hash' => Hash::make('le van tam'),
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['username' => 'minhkhoi99'],
            [
                'name' => 'Nguyễn Minh Khôi',
                'email' => 'khoi.nguyen@gmail.com',
                'phone' => '0909441288',
                'date_of_birth' => '2001-08-15',
                'gender' => Gender::Male,
                'role' => UserRole::Customer,
                'status' => UserStatus::Active,
                'security_question' => 'Tên trường tiểu học đầu tiên của bạn là gì?',
                'security_answer_hash' => Hash::make('nguyen du'),
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
            ]
        );

        $movies = collect([
            [
                'title' => 'Inside Out 2',
                'slug' => 'inside-out-2',
                'description' => 'Riley bước sang tuổi 13 và trụ sở cảm xúc đón thêm Lo Âu, Ganh Tị và Xấu Hổ.',
                'genre' => 'Hoạt hình, Phiêu lưu',
                'duration_minutes' => 96,
                'director' => 'Kelsey Mann',
                'cast' => 'Amy Poehler, Maya Hawke, Kensington Tallman',
                'country' => 'Mỹ',
                'age_rating' => AgeRating::P,
                'release_date' => now()->subDays(10)->toDateString(),
                'poster_url' => 'https://image.tmdb.org/t/p/w500/vpnVM9B6NMmQpWeZvzLvDESb2QY.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xg27NrXi7VXCGUr7MG75UqLl6Vg.jpg',
                'trailer_url' => 'https://www.youtube.com/embed/LEjhY15eCx0',
                'status' => MovieStatus::NowShowing,
                'avg_rating' => 4.80,
                'review_count' => 1,
            ],
            [
                'title' => 'Dune: Part Two',
                'slug' => 'dune-part-two',
                'description' => 'Paul Atreides hợp lực cùng Chani và tộc người Fremen trên hành tinh cát Arrakis.',
                'genre' => 'Khoa học viễn tưởng, Hành động',
                'duration_minutes' => 166,
                'director' => 'Denis Villeneuve',
                'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson',
                'country' => 'Mỹ',
                'age_rating' => AgeRating::T16,
                'release_date' => now()->subDays(5)->toDateString(),
                'poster_url' => 'https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xOMo8BRK7PfcJv9JCnx7s5hj0PX.jpg',
                'trailer_url' => 'https://www.youtube.com/embed/Way9Dexny3w',
                'status' => MovieStatus::NowShowing,
                'avg_rating' => 4.90,
                'review_count' => 0,
            ],
            [
                'title' => 'Interstellar: Hố Đen Tử Thần',
                'slug' => 'interstellar',
                'description' => 'Nhóm phi hành gia vượt qua lỗ sâu không gian để tìm kiếm hành tinh mới cho nhân loại.',
                'genre' => 'Khoa học viễn tưởng, Phiêu lưu',
                'duration_minutes' => 169,
                'director' => 'Christopher Nolan',
                'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
                'country' => 'Mỹ',
                'age_rating' => AgeRating::T13,
                'release_date' => now()->addDays(14)->toDateString(),
                'poster_url' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xJHokMbljvjADYdit5fK5VQsXEG.jpg',
                'trailer_url' => 'https://www.youtube.com/embed/zSWdZVtXT7E',
                'status' => MovieStatus::ComingSoon,
                'avg_rating' => 0,
                'review_count' => 0,
            ],
        ])->map(fn (array $data) => Movie::updateOrCreate(['slug' => $data['slug']], $data));

        $cinema = Cinema::updateOrCreate(
            ['slug' => 'ptfilm-quan-1'],
            [
                'name' => 'PTFilm Nguyễn Du',
                'address' => '116 Nguyễn Du, Quận 1, TP.HCM',
                'city' => 'TP. Hồ Chí Minh',
                'phone' => '02838221199',
                'status' => 'active',
            ]
        );

        $room = Room::updateOrCreate(
            ['cinema_id' => $cinema->id, 'name' => 'Phòng 01 - IMAX'],
            [
                'room_type' => RoomType::Imax,
                'total_rows' => 6,
                'total_cols' => 8,
                'status' => 'active',
            ]
        );

        $rows = ['A', 'B', 'C', 'D', 'E', 'F'];
        $seats = collect();
        foreach ($rows as $rowIdx => $rowLabel) {
            for ($col = 1; $col <= 8; $col++) {
                $seatType = match (true) {
                    $rowLabel === 'F' => SeatType::Couple,
                    $rowIdx >= 2 && $rowIdx <= 4 => SeatType::Vip,
                    default => SeatType::Standard,
                };
                $pairCode = $seatType === SeatType::Couple
                    ? sprintf('%s%d-%d', $rowLabel, (int) ceil($col / 2) * 2 - 1, (int) ceil($col / 2) * 2)
                    : null;

                $seats->push(Seat::updateOrCreate(
                    ['room_id' => $room->id, 'seat_code' => $rowLabel.$col],
                    [
                        'row_label' => $rowLabel,
                        'col_number' => $col,
                        'seat_type' => $seatType,
                        'pair_code' => $pairCode,
                        'is_broken' => $rowLabel === 'A' && $col === 8,
                    ]
                ));
            }
        }

        $startTime = now()->addDay()->setTime(19, 30);
        $showtime = Showtime::updateOrCreate(
            ['movie_id' => $movies[0]->id, 'room_id' => $room->id, 'start_time' => $startTime],
            [
                'end_time' => (clone $startTime)->addMinutes($movies[0]->duration_minutes + 15),
                'format' => RoomType::Imax,
                'status' => ShowtimeStatus::Scheduled,
            ]
        );

        foreach ([SeatType::Standard->value => 85000, SeatType::Vip->value => 110000, SeatType::Couple->value => 190000] as $type => $price) {
            ShowtimePrice::updateOrCreate(
                ['showtime_id' => $showtime->id, 'seat_type' => $type],
                ['price' => $price]
            );
        }

        $combo = Combo::updateOrCreate(
            ['slug' => 'combo-couple-bap-nuoc'],
            [
                'name' => 'Combo Đôi Bắp Ngọt + 2 Pepsi',
                'description' => '1 bắp rang bơ lớn + 2 nước ngọt cỡ lớn.',
                'price' => 99000,
                'status' => ComboStatus::Active,
            ]
        );

        $promotion = Promotion::updateOrCreate(
            ['code' => 'PTFILM20'],
            [
                'title' => 'Giảm 20% vé cuối tuần',
                'description' => 'Áp dụng cho hóa đơn từ 150.000đ trở lên.',
                'discount_type' => DiscountType::Percent,
                'discount_value' => 20,
                'min_order_amount' => 150000,
                'max_discount_amount' => 50000,
                'usage_limit' => 500,
                'used_count' => 1,
                'start_date' => now()->subDays(7),
                'end_date' => now()->addDays(30),
                'status' => 'active',
            ]
        );

        $sampleSeat = $seats->firstWhere('seat_code', 'C4');
        $booking = Booking::updateOrCreate(
            ['booking_code' => 'PTF-20260001'],
            [
                'user_id' => $customer->id,
                'showtime_id' => $showtime->id,
                'promotion_id' => $promotion->id,
                'ticket_amount' => 110000,
                'combo_amount' => 99000,
                'discount_amount' => 41800,
                'total_amount' => 167200,
                'status' => BookingStatus::Paid,
                'qr_token' => Str::uuid()->toString(),
            ]
        );

        if ($sampleSeat) {
            BookingSeat::updateOrCreate(
                ['booking_id' => $booking->id, 'seat_id' => $sampleSeat->id],
                ['showtime_id' => $showtime->id, 'price' => 110000]
            );
        }

        BookingCombo::updateOrCreate(
            ['booking_id' => $booking->id, 'combo_id' => $combo->id],
            ['quantity' => 1, 'unit_price' => 99000, 'subtotal' => 99000]
        );

        Payment::updateOrCreate(
            ['transaction_code' => 'VNPAY-20260001'],
            [
                'booking_id' => $booking->id,
                'method' => PaymentMethod::Vnpay,
                'amount' => 167200,
                'status' => 'success',
                'paid_at' => now(),
                'gateway_response' => ['response_code' => '00', 'bank_code' => 'NCB'],
            ]
        );

        Review::updateOrCreate(
            ['user_id' => $customer->id, 'movie_id' => $movies[0]->id],
            [
                'rating' => 5,
                'comment' => 'Phim rất cảm động và hình ảnh tuyệt đẹp!',
                'is_visible' => true,
            ]
        );

        RefundRequest::updateOrCreate(
            ['booking_id' => $booking->id, 'user_id' => $customer->id],
            [
                'reason' => 'Dữ liệu mẫu yêu cầu hoàn tiền (chờ duyệt)',
                'refund_amount' => 167200,
                'status' => RefundStatus::Pending,
                'approved_by' => $admin->id,
            ]
        );
    }
}
