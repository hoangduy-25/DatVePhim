<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ComboStatus;
use App\Enums\DiscountType;
use App\Enums\PaymentMethod;
use App\Enums\RoomType;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Cinema;
use App\Models\Combo;
use App\Models\Movie;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\Room;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\ShowtimePrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $otherCustomer;

    private Showtime $showtime;

    private Room $room;

    private Seat $seatA1;

    private Seat $seatA2;

    private Seat $seatBroken;

    private Seat $seatVip;

    private Seat $coupleF1;

    private Seat $coupleF2;

    private Combo $combo;

    private Promotion $promotion;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->customer = User::where('username', 'minhkhoi99')->firstOrFail();
        $this->otherCustomer = User::factory()->create(['username' => 'otheruser']);
        $this->showtime = Showtime::query()->firstOrFail();
        $this->room = $this->showtime->room;

        $this->seatA1 = Seat::where('room_id', $this->room->id)->where('seat_code', 'A1')->firstOrFail();
        $this->seatA2 = Seat::where('room_id', $this->room->id)->where('seat_code', 'A2')->firstOrFail();
        $this->seatBroken = Seat::where('room_id', $this->room->id)->where('seat_code', 'A8')->firstOrFail();
        $this->seatVip = Seat::where('room_id', $this->room->id)->where('seat_code', 'C5')->firstOrFail();
        $this->coupleF1 = Seat::where('room_id', $this->room->id)->where('seat_code', 'F1')->firstOrFail();
        $this->coupleF2 = Seat::where('room_id', $this->room->id)->where('seat_code', 'F2')->firstOrFail();

        $this->combo = Combo::query()->firstOrFail();
        $this->promotion = Promotion::where('code', 'PTFILM20')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_when_accessing_booking_flow(): void
    {
        $this->get(route('bookings.create'))->assertRedirect(route('login'));
        $this->get(route('bookings.seat-map', $this->showtime))->assertRedirect(route('login'));
    }

    public function test_customer_can_select_showtime_and_redirect_to_seat_map(): void
    {
        $this->actingAs($this->customer);

        $this->get(route('bookings.create'))
            ->assertOk()
            ->assertSee('Inside Out 2');

        $this->post(route('bookings.select-showtime'), [
            'showtime_id' => $this->showtime->id,
        ])
            ->assertRedirect(route('bookings.seat-map', $this->showtime))
            ->assertSessionHas('booking.showtime_id', $this->showtime->id);
    }

    public function test_empty_room_shows_not_ready_message(): void
    {
        $movie = Movie::query()->firstOrFail();
        $cinema = Cinema::query()->firstOrFail();
        $emptyRoom = Room::create([
            'cinema_id' => $cinema->id,
            'name' => 'Phòng trống',
            'room_type' => RoomType::TwoD,
            'total_rows' => 0,
            'total_cols' => 0,
            'status' => 'active',
        ]);
        $emptyShowtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $emptyRoom->id,
            'start_time' => now()->addDays(2)->setTime(20, 0),
            'end_time' => now()->addDays(2)->setTime(22, 0),
            'format' => RoomType::TwoD,
            'status' => ShowtimeStatus::Scheduled,
        ]);
        ShowtimePrice::create([
            'showtime_id' => $emptyShowtime->id,
            'seat_type' => SeatType::Standard,
            'price' => 70000,
        ]);

        $this->actingAs($this->customer)
            ->get(route('bookings.seat-map', $emptyShowtime))
            ->assertOk()
            ->assertSee('Phòng chiếu chưa sẵn sàng');
    }

    public function test_customer_can_hold_seats_and_couple_pair_price_is_calculated_correctly(): void
    {
        $this->actingAs($this->customer);

        // Select 1 standard (85,000) + 1 VIP (110,000) + 1 seat from couple pair F1 (auto-expands F2 -> 190,000)
        $response = $this->post(route('bookings.hold-seats', $this->showtime), [
            'seat_ids' => [$this->seatA1->id, $this->seatVip->id, $this->coupleF1->id],
        ]);

        $booking = Booking::where('user_id', $this->customer->id)
            ->where('status', BookingStatus::Pending->value)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.combos', $booking));

        $this->assertSame(85000 + 110000 + 190000, $booking->ticket_amount);
        $this->assertSame(385000, $booking->total_amount);
        $this->assertNotNull($booking->hold_expires_at);
        $this->assertTrue($booking->hold_expires_at->isFuture());
        $this->assertCount(4, $booking->bookingSeats);
        $this->assertTrue($booking->bookingSeats->pluck('seat_id')->contains($this->coupleF2->id));
    }

    public function test_broken_seat_and_double_booking_and_empty_selection_are_blocked(): void
    {
        $this->actingAs($this->customer);

        // Empty selection (UC-12 alt 3a)
        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => []])
            ->assertSessionHasErrors('seat_ids');

        // Broken seat (UC-12 alt 1a)
        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatBroken->id]])
            ->assertRedirect(route('bookings.seat-map', $this->showtime))
            ->assertSessionHas('error');

        // Max seats exceeded (UC-12 alt 1b)
        $tooManySeatIds = Seat::where('room_id', $this->room->id)
            ->where('is_broken', false)
            ->limit(9)
            ->pluck('id')
            ->all();

        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => $tooManySeatIds])
            ->assertSessionHasErrors('seat_ids');

        // Hold A1 by customer 1
        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id]])
            ->assertSessionHas('success');

        // Customer 2 tries to hold A1 (UC-12 alt 4a)
        $this->actingAs($this->otherCustomer)
            ->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id]])
            ->assertRedirect(route('bookings.seat-map', $this->showtime))
            ->assertSessionHas('error');
    }

    public function test_expired_hold_is_released_by_command_and_seats_become_available_again(): void
    {
        $expiredBooking = Booking::create([
            'booking_code' => 'PTF-EXP-0001',
            'user_id' => $this->otherCustomer->id,
            'showtime_id' => $this->showtime->id,
            'ticket_amount' => 85000,
            'combo_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 85000,
            'status' => BookingStatus::Pending,
            'hold_expires_at' => now()->subMinute(),
        ]);

        BookingSeat::create([
            'booking_id' => $expiredBooking->id,
            'showtime_id' => $this->showtime->id,
            'seat_id' => $this->seatA2->id,
            'price' => 85000,
        ]);

        $this->artisan('bookings:release-expired')->assertSuccessful();

        $expiredBooking->refresh();
        $this->assertSame(BookingStatus::Expired, $expiredBooking->status);

        $this->actingAs($this->customer)
            ->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA2->id]])
            ->assertSessionHas('success');
    }

    public function test_combo_selection_and_validation_work_correctly(): void
    {
        $this->actingAs($this->customer);

        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id]]);
        $booking = Booking::where('user_id', $this->customer->id)->where('status', BookingStatus::Pending->value)->firstOrFail();

        // Invalid quantity (UC-13 alt 2b)
        $this->post(route('bookings.combos.store', $booking), [
            'combos' => [$this->combo->id => -1],
        ])->assertSessionHasErrors('combos.'.$this->combo->id);

        $this->post(route('bookings.combos.store', $booking), [
            'combos' => [$this->combo->id => 11],
        ])->assertSessionHasErrors('combos.'.$this->combo->id);

        // Inactive combo rejected
        $inactiveCombo = Combo::create([
            'name' => 'Combo Ngừng Bán',
            'slug' => 'combo-ngung-ban',
            'description' => 'Không còn bán',
            'price' => 50000,
            'status' => ComboStatus::Inactive,
        ]);

        $this->post(route('bookings.combos.store', $booking), [
            'combos' => [$inactiveCombo->id => 1],
        ])->assertSessionHas('error');

        // Valid combo selection
        $this->post(route('bookings.combos.store', $booking), [
            'combos' => [$this->combo->id => 2],
        ])->assertRedirect(route('bookings.summary', $booking));

        $booking->refresh();
        $this->assertSame(99000 * 2, $booking->combo_amount);
        $this->assertSame(85000 + 198000, $booking->total_amount);
    }

    public function test_promotion_validation_rules_and_discount_calculation(): void
    {
        $this->actingAs($this->customer);

        // Hold 1 standard seat (85,000) -> below PTFILM20 min_order_amount (150,000)
        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id]]);
        $booking = Booking::where('user_id', $this->customer->id)->where('status', BookingStatus::Pending->value)->firstOrFail();

        // Invalid code (UC-14 alt 3a)
        $this->postJson(route('bookings.promotion.apply', $booking), ['code' => 'NOTEXIST'])
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Mã giảm giá không hợp lệ.']);

        // Min order amount not reached (UC-14 alt 3c)
        $this->postJson(route('bookings.promotion.apply', $booking), ['code' => 'ptfilm20'])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // Expired promo (UC-14 alt 3b)
        Promotion::create([
            'code' => 'EXPIRED10',
            'title' => 'Hết hạn',
            'discount_type' => DiscountType::Fixed,
            'discount_value' => 10000,
            'min_order_amount' => 0,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDay(),
            'status' => 'active',
        ]);
        $this->postJson(route('bookings.promotion.apply', $booking), ['code' => 'EXPIRED10'])
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Mã giảm giá đã hết hạn.']);

        // Exhausted promo (UC-14 alt 3b)
        Promotion::create([
            'code' => 'SOLDOUT',
            'title' => 'Hết lượt',
            'discount_type' => DiscountType::Fixed,
            'discount_value' => 20000,
            'min_order_amount' => 0,
            'usage_limit' => 5,
            'used_count' => 5,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'status' => 'active',
        ]);
        $this->postJson(route('bookings.promotion.apply', $booking), ['code' => 'SOLDOUT'])
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng.']);

        // Add combo so subtotal = 85,000 + 99,000 = 184,000 >= 150,000
        $this->post(route('bookings.combos.store', $booking), ['combos' => [$this->combo->id => 1]]);

        // Apply PTFILM20 (20% of 184,000 = 36,800 <= max 50,000)
        $this->postJson(route('bookings.promotion.apply', $booking), ['code' => 'ptfilm20'])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'code' => 'PTFILM20',
                    'discount_amount' => 36800,
                    'total_amount' => 147200,
                ],
            ]);

        // Remove promo
        $this->deleteJson(route('bookings.promotion.remove', $booking))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'discount_amount' => 0,
                    'total_amount' => 184000,
                ],
            ]);
    }

    public function test_full_payment_success_generates_qr_increments_promo_and_sends_email(): void
    {
        Mail::fake();

        $this->actingAs($this->customer);

        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id, $this->seatA2->id]]);
        $booking = Booking::where('user_id', $this->customer->id)->where('status', BookingStatus::Pending->value)->firstOrFail();

        $this->post(route('bookings.promotion.apply', $booking), ['code' => 'PTFILM20'])->assertRedirect();
        $initialUsedCount = $this->promotion->fresh()->used_count;

        // Invalid payment method (UC-15 alt 3a)
        $this->post(route('payment.pay', $booking), ['method' => ''])->assertSessionHasErrors('method');

        // Initiate payment
        $payResponse = $this->post(route('payment.pay', $booking), ['method' => PaymentMethod::Vnpay->value]);
        $payment = Payment::where('booking_id', $booking->id)->firstOrFail();
        $payResponse->assertRedirect(route('payment.gateway', $payment));

        $this->get(route('payment.gateway', $payment))->assertOk();

        // Simulate successful gateway callback
        $this->post(route('payment.callback', $payment), ['result' => 'success'])
            ->assertRedirect(route('payment.success', $booking));

        $booking->refresh();
        $payment->refresh();

        $this->assertSame(BookingStatus::Paid, $booking->status);
        $this->assertNotNull($booking->qr_token);
        $this->assertNull($booking->hold_expires_at);
        $this->assertSame('success', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame($initialUsedCount + 1, $this->promotion->fresh()->used_count);

        Mail::assertSent(BookingConfirmationMail::class, function (BookingConfirmationMail $mail) use ($booking) {
            return $mail->hasTo($this->customer->email) && $mail->booking->id === $booking->id;
        });

        $this->get(route('payment.success', $booking))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee($booking->qr_token);
    }

    public function test_payment_cancel_and_failure_and_expiry_and_ownership_protection(): void
    {
        $this->actingAs($this->customer);

        $this->post(route('bookings.hold-seats', $this->showtime), ['seat_ids' => [$this->seatA1->id]]);
        $booking = Booking::where('user_id', $this->customer->id)->where('status', BookingStatus::Pending->value)->firstOrFail();

        // Another user cannot view or pay this booking
        $this->actingAs($this->otherCustomer)->get(route('bookings.combos', $booking))->assertForbidden();
        $this->actingAs($this->otherCustomer)->get(route('bookings.summary', $booking))->assertForbidden();

        // Back to owner: initiate payment and cancel (UC-15 alt 5a)
        $this->actingAs($this->customer)->post(route('payment.pay', $booking), ['method' => PaymentMethod::Momo->value]);
        $payment = Payment::where('booking_id', $booking->id)->firstOrFail();

        $this->post(route('payment.callback', $payment), ['result' => 'cancelled'])
            ->assertRedirect(route('bookings.summary', $booking));

        $this->assertSame(BookingStatus::Pending, $booking->fresh()->status);
        $this->assertSame('cancelled', $payment->fresh()->status);

        // Retry and fail (UC-15 alt 6a)
        $this->post(route('payment.callback', $payment), ['result' => 'failed'])
            ->assertRedirect(route('payment.failed', ['booking' => $booking, 'reason' => 'failed']));

        $this->get(route('payment.failed', ['booking' => $booking, 'reason' => 'failed']))
            ->assertOk()
            ->assertSee('Thử thanh toán lại');

        // Hold expires before callback completes (UC-15 alt 6b)
        $booking->update(['hold_expires_at' => now()->subMinute()]);

        $this->post(route('payment.callback', $payment), ['result' => 'success'])
            ->assertRedirect(route('payment.failed', ['booking' => $booking, 'reason' => 'expired']));

        $this->assertSame(BookingStatus::Expired, $booking->fresh()->status);
    }
}
