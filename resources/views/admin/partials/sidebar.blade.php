<aside class="sidebar">
    <ul>
        <li><a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a></li>
        <li><a href="#" class="{{ request()->is('admin/movies*') ? 'active' : '' }}">Quản lý phim</a></li>
        <li><a href="#" class="{{ request()->is('admin/combos*') ? 'active' : '' }}">Quản lý Combo bắp nước</a></li>
        <li><a href="#" class="{{ request()->is('admin/promotions*') ? 'active' : '' }}">Khuyến mãi</a></li>
    </ul>
</aside>