@extends('layouts.admin')

@section('title', 'Rạp, Phòng & Sơ đồ ghế — PTFilm Admin')
@section('page_title', 'Quản lý Rạp, Phòng & Sơ đồ ghế')
@section('page_subtitle', 'Quản lý cụm rạp, phòng chiếu, phân loại ghế và khóa ghế hỏng (UC-31 → UC-39)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
     x-data="{
        cinemas: @js($cinemas),
        selectedCinemaId: {{ $cinemas[0]['id'] }},
        selectedRoomName: '{{ $cinemas[0]['rooms'][0]['name'] }}',
        tool: 'vip',
        seatRows: @js($seatMap),
        get activeCinema() {
            return this.cinemas.find(c => c.id === this.selectedCinemaId) || this.cinemas[0];
        },
        applyTool(seat) {
            if (this.tool === 'broken') {
                seat.status = seat.status === 'broken' ? 'available' : 'broken';
            } else {
                seat.status = 'available';
                seat.seat_type = this.tool;
            }
        }
     }">

    <!-- Left: Cinemas & Rooms -->
    <div class="lg:col-span-5 space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Danh sách cụm rạp</h2>
                <button @click="showToast('Mở form thêm cụm rạp mới (Demo)', 'info')"
                        class="px-3 py-1.5 rounded-lg bg-[#1e5bf0] text-white text-xs font-semibold cursor-pointer">
                    + Thêm rạp
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="c in cinemas" :key="c.id">
                    <div @click="selectedCinemaId = c.id; selectedRoomName = c.rooms[0].name"
                         class="p-3.5 rounded-xl border cursor-pointer transition"
                         :class="selectedCinemaId === c.id ? 'border-[#1e5bf0] bg-blue-50/40' : 'border-slate-200 hover:bg-slate-50'">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900" x-text="c.name"></span>
                            <span class="text-[11px] font-medium text-slate-500" x-text="c.rooms.length + ' phòng'"></span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="c.address"></div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Rooms of selected cinema -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Phòng chiếu — <span x-text="activeCinema.name"></span></h3>
                <button @click="showToast('Mở form thêm phòng chiếu (Demo)', 'info')"
                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium cursor-pointer">
                    + Thêm phòng
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="r in activeCinema.rooms" :key="r.id">
                    <div @click="selectedRoomName = r.name"
                         class="p-3 rounded-lg border flex items-center justify-between cursor-pointer text-xs transition"
                         :class="selectedRoomName === r.name ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 hover:bg-slate-50 text-slate-700'">
                        <div>
                            <span class="font-bold" x-text="r.name"></span>
                            <span class="ml-2 text-[11px] opacity-75" x-text="r.total_rows + ' hàng × ' + r.total_cols + ' cột'"></span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                              :class="selectedRoomName === r.name ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'"
                              x-text="r.room_type"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Right: Interactive Seat Map Editor (UC-37, UC-38, UC-39) -->
    <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Thiết lập sơ đồ ghế — <span x-text="selectedRoomName"></span></h2>
                <p class="text-xs text-slate-500">Chọn công cụ bên dưới rồi click trực tiếp lên ghế để đổi loại hoặc khóa ghế hỏng.</p>
            </div>
            <button @click="showToast('Đã lưu sơ đồ ghế cho ' + selectedRoomName, 'success')"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                Lưu sơ đồ
            </button>
        </div>

        <!-- Brush Tools -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium mr-1">Công cụ:</span>
            <button @click="tool = 'standard'" class="px-3 py-1.5 rounded-lg border font-medium cursor-pointer"
                    :class="tool === 'standard' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'">
                Ghế thường
            </button>
            <button @click="tool = 'vip'" class="px-3 py-1.5 rounded-lg border font-medium cursor-pointer"
                    :class="tool === 'vip' ? 'bg-amber-500 text-white border-amber-500' : 'bg-amber-50 text-amber-800 border-amber-200'">
                Ghế VIP
            </button>
            <button @click="tool = 'couple'" class="px-3 py-1.5 rounded-lg border font-medium cursor-pointer"
                    :class="tool === 'couple' ? 'bg-pink-600 text-white border-pink-600' : 'bg-pink-50 text-pink-700 border-pink-200'">
                Ghế đôi
            </button>
            <button @click="tool = 'broken'" class="px-3 py-1.5 rounded-lg border font-medium cursor-pointer"
                    :class="tool === 'broken' ? 'bg-red-600 text-white border-red-600' : 'bg-red-50 text-red-700 border-red-200'">
                Khóa / Mở ghế hỏng
            </button>
        </div>

        <!-- Grid -->
        <div class="overflow-x-auto py-3 bg-slate-50 rounded-xl border border-slate-200">
            <div class="min-w-[480px] flex flex-col items-center space-y-2">
                <div class="w-72 h-1.5 rounded-full bg-slate-300 mb-3"></div>
                <template x-for="rowObj in seatRows" :key="rowObj.row">
                    <div class="flex items-center gap-1.5">
                        <span class="w-5 text-[11px] font-bold text-slate-400 text-center" x-text="rowObj.row"></span>
                        <template x-for="seat in rowObj.seats" :key="seat.code">
                            <button type="button" @click="applyTool(seat)"
                                    class="h-7 rounded text-[10px] font-semibold border transition cursor-pointer"
                                    :class="[
                                        seat.seat_type === 'couple' ? 'w-14' : 'w-7',
                                        seat.status === 'broken' ? 'bg-red-100 border-red-300 text-red-600 line-through' :
                                        seat.seat_type === 'vip' ? 'bg-amber-100 border-amber-300 text-amber-900' :
                                        seat.seat_type === 'couple' ? 'bg-pink-100 border-pink-300 text-pink-800' :
                                        'bg-white border-slate-300 text-slate-700'
                                    ]"
                                    x-text="seat.status === 'broken' ? '×' : seat.code"></button>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
