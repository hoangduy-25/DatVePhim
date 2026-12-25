<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đặt vé — {{ $booking->booking_code }}</title>
</head>
<body style="font-family: Arial, sans-serif; background: #0f1014; color: #f4f5f7; padding: 24px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #181a20; border: 1px solid #2b2e37; border-radius: 16px; padding: 28px;">
        <h1 style="margin: 0 0 8px; font-size: 20px; color: #ffffff;">PTFilm — Xác nhận đặt vé thành công</h1>
        <p style="margin: 0 0 20px; font-size: 13px; color: #a1a1aa;">
            Xin chào <strong style="color: #ffffff;">{{ $booking->user?->name ?? 'Quý khách' }}</strong>,
            cảm ơn bạn đã đặt vé tại PTFilm. Dưới đây là thông tin vé điện tử của bạn.
        </p>

        <div style="background: #0d0e10; border-radius: 12px; padding: 16px; font-size: 13px; line-height: 1.7;">
            <div><strong>Mã đặt vé:</strong> <span style="color: #a3e635;">{{ $booking->booking_code }}</span></div>
            <div><strong>Phim:</strong> {{ $booking->showtime->movie->title }}</div>
            <div><strong>Rạp / Phòng:</strong> {{ $booking->showtime->room->cinema->name }} · {{ $booking->showtime->room->name }}</div>
            <div><strong>Suất chiếu:</strong> {{ $booking->showtime->start_time->format('H:i') }} - {{ $booking->showtime->end_time->format('H:i') }}, {{ $booking->showtime->start_time->format('d/m/Y') }}</div>
            <div><strong>Ghế:</strong> {{ $booking->bookingSeats->pluck('seat.seat_code')->implode(', ') }}</div>
            @if ($booking->bookingCombos->isNotEmpty())
                <div><strong>Combo:</strong> {{ $booking->bookingCombos->map(fn ($c) => $c->combo->name.' ×'.$c->quantity)->implode(', ') }}</div>
            @endif
            @if ($booking->payment)
                <div><strong>Phương thức thanh toán:</strong> {{ $booking->payment->method->label() }} ({{ $booking->payment->transaction_code }})</div>
            @endif
            @if ($booking->discount_amount > 0 && $booking->promotion)
                <div><strong>Giảm giá ({{ $booking->promotion->code }}):</strong> -{{ number_format($booking->discount_amount, 0, ',', '.') }}đ</div>
            @endif
            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #2b2e37;">
                <strong>Tổng thanh toán:</strong> {{ number_format($booking->total_amount, 0, ',', '.') }}đ
            </div>
        </div>

        <div style="margin-top: 18px; padding: 14px; background: #101216; border: 1px dashed #3f4350; border-radius: 12px; text-align: center;">
            <div style="font-size: 12px; color: #a1a1aa; margin-bottom: 6px;">Mã soát vé QR (đưa cho nhân viên tại quầy):</div>
            <div style="font-family: monospace; font-size: 13px; color: #ffffff; word-break: break-all;">{{ $booking->qr_token }}</div>
        </div>

        <p style="margin: 20px 0 0; font-size: 11px; color: #71717a; text-align: center;">
            Vui lòng có mặt tại rạp trước giờ chiếu 15 phút. Chúc bạn xem phim vui vẻ!
        </p>
    </div>
</body>
</html>
