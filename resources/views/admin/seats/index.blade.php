@extends('layouts.admin')

@section('title', "Sơ đồ ghế — {$room->name} — PTFilm Admin")
@section('page_title', "Sơ đồ ghế — {$room->cinema->name} / {$room->name}")
@section('page_subtitle', 'Sinh lưới ghế tự động, phân loại ghế Thường / VIP / Đôi và khóa ghế hỏng (UC-37 → UC-39)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
     x-data="{
        selectedIds: [],
        seatType: 'vip',
        toggleSelect(id) {
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(i => i !== id);
            } else {
                this.selectedIds.push(id);
            }
        },
        selectRow(ids) {
            const allSelected = ids.every(id => this.selectedIds.includes(id));
            if (allSelected) {
                this.selectedIds = this.selectedIds.filter(id => !ids.includes(id));
            } else {
                this.selectedIds = [...new Set([...this.selectedIds, ...ids])];
            }
        },
        selectCol(ids) {
            this.selectRow(ids);
        }
     }">

    <!-- Left: Sinh lưới ghế (UC-37) & Cấu hình loại ghế (UC-38) -->
    <div class="lg:col-span-4 space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3 text-xs">
            <a href="{{ route('admin.rooms.index', $room->cinema) }}" class="inline-flex items-center gap-1.5 font-medium text-slate-600 hover:text-slate-900">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Quay lại danh sách phòng</span>
            </a>

            <h3 class="text-sm font-bold text-slate-900 pt-2 border-t border-slate-100">Thiết lập sơ đồ ghế (UC-37)</h3>
            <form method="POST"
                  action="{{ route('admin.seats.generate', $room) }}"
                  onsubmit="return {{ $seatRows->isNotEmpty() ? "confirm('Phòng đã có sơ đồ ghế cũ. Tạo mới sẽ thay thế toàn bộ sơ đồ hiện tại. Tiếp tục?')" : 'true' }};"
                  class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 mb-1">Số hàng (1–26)</label>
                        <input type="number" name="total_rows" min="1" max="26" value="{{ old('total_rows', $room->total_rows ?: 8) }}" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Số cột (1–30)</label>
                        <input type="number" name="total_cols" min="1" max="30" value="{{ old('total_cols', $room->total_cols ?: 10) }}" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white font-semibold cursor-pointer">
                    Tạo & Lưu sơ đồ ghế
                </button>
            </form>
        </div>

        <!-- UC-38: Cấu hình loại ghế -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Cấu hình loại ghế & Lối đi (UC-38)</h3>
            <p class="text-slate-500">Click chọn từng ô, click chữ cái đầu hàng để chọn cả hàng, hoặc click số cột phía trên để chọn cả cột (tạo lối đi).</p>

            <form method="POST" action="{{ route('admin.seats.update-types', $room) }}" class="space-y-3">
                @csrf
                @method('PUT')
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="seat_ids[]" :value="id">
                </template>

                <div>
                    <label class="block text-slate-600 mb-1">Đang chọn: <strong x-text="selectedIds.length"></strong> ghế</label>
                    <select name="seat_type" x-model="seatType" class="select select-sm select-bordered w-full bg-white text-xs">
                        @foreach (\App\Enums\SeatType::cases() as $type)
                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="button" @click="selectedIds = []" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Bỏ chọn</button>
                    <button type="submit" :disabled="selectedIds.length === 0"
                            class="flex-1 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-semibold cursor-pointer">
                        Lưu cấu hình
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right: Seat Grid & Lock Broken Seat (UC-39) -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-200 text-xs">
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-slate-200 inline-block"></span> Thường</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-amber-400 inline-block"></span> VIP</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-pink-500 inline-block"></span> Đôi</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded border border-dashed border-slate-300 bg-white inline-block"></span> Lối đi</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded bg-red-600 inline-block"></span> Hỏng (Đã khóa)</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-4 h-4 rounded ring-2 ring-[#1e5bf0] inline-block"></span> Đang chọn</span>
            </div>
            <div class="font-semibold text-slate-700">
                Tổng ghế thực tế: <span class="text-slate-900">{{ $totalSellableSeats }}</span> ghế
            </div>
        </div>

        @if ($seatRows->isEmpty())
            <div class="py-12 text-center text-xs text-slate-400">
                Phòng chiếu chưa có sơ đồ ghế. Hãy nhập số hàng và số cột ở bên trái để tạo sơ đồ.
            </div>
        @else
            <div class="overflow-x-auto py-4 bg-slate-50 rounded-xl border border-slate-200">
                <div class="min-w-[520px] flex flex-col items-center space-y-2 px-4">
                    <div class="w-72 h-2 rounded-full bg-slate-300 mb-1"></div>
                    <div class="text-[10px] uppercase tracking-widest text-slate-400 mb-3">Màn hình</div>

                    @php
                        $colSeatIdsMap = $seatRows->flatten(1)->groupBy('col_number')->map(fn ($colSeats) => $colSeats->pluck('id')->values());
                    @endphp
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7"></span>
                        <div class="flex items-center gap-1.5">
                            @foreach ($colSeatIdsMap as $colNum => $colIds)
                                <button type="button"
                                        @click="selectCol(@js($colIds))"
                                        title="Chọn cả cột {{ $colNum }} (tiện tạo lối đi)"
                                        class="w-9 h-6 rounded bg-slate-200/80 hover:bg-slate-300 text-[10px] font-bold text-slate-600 cursor-pointer">
                                    C{{ $colNum }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @foreach ($seatRows as $rowLabel => $seats)
                        @php
                            $rowSeatIds = $seats
                                ->where('seat_type', '!=', \App\Enums\SeatType::Aisle)
                                ->pluck('id')
                                ->values();
                        @endphp
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="selectRow(@js($rowSeatIds))"
                                    title="Chọn cả hàng {{ $rowLabel }} (tự bỏ qua ô lối đi)"
                                    class="w-7 h-7 rounded bg-slate-200 hover:bg-slate-300 text-[11px] font-bold text-slate-700 cursor-pointer">
                                {{ $rowLabel }}
                            </button>

                            <div class="flex items-center gap-1.5">
                                @foreach ($seats as $seat)
                                    @php
                                        $isAisle = $seat->seat_type === \App\Enums\SeatType::Aisle;
                                        $bgClass = match (true) {
                                            $isAisle => 'border border-dashed border-slate-300 bg-white/60 text-slate-400',
                                            $seat->is_broken => 'bg-red-600 text-white',
                                            $seat->seat_type === \App\Enums\SeatType::Vip => 'bg-amber-400 text-slate-900',
                                            $seat->seat_type === \App\Enums\SeatType::Couple => 'bg-pink-500 text-white',
                                            default => 'bg-slate-200 text-slate-800',
                                        };
                                    @endphp
                                    <div class="relative group">
                                        <button type="button"
                                                @click="toggleSelect({{ $seat->id }})"
                                                :class="selectedIds.includes({{ $seat->id }}) ? 'ring-2 ring-[#1e5bf0] ring-offset-1' : ''"
                                                class="w-9 h-8 rounded text-[10px] font-bold transition cursor-pointer {{ $bgClass }}"
                                                title="{{ $isAisle ? 'Lối đi' : $seat->seat_code.' ('.$seat->seat_type->label().')' }}{{ $seat->pair_code ? ' · Cặp '.$seat->pair_code : '' }}">
                                            {{ $isAisle ? '·' : $seat->seat_code }}
                                        </button>

                                        @if (! $isAisle)
                                            <!-- Quick lock/unlock broken seat (UC-39) -->
                                            <form method="POST" action="{{ route('admin.seats.toggle-broken', $seat) }}" class="hidden group-hover:block absolute -top-2 -right-2 z-10">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        title="{{ $seat->is_broken ? 'Mở khóa ghế' : 'Khóa ghế hỏng' }}"
                                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[9px] flex items-center justify-center shadow cursor-pointer">
                                                    {{ $seat->is_broken ? '✓' : '✕' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection