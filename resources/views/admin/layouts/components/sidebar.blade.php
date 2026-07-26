<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Dapur Rasa</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Website</span>
        </li>
        <li
            class="menu-item {{ request()->routeIs('admin.berita', 'admin.berita.create', 'admin.berita.edit') ? 'open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="Account Settings">Berita</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.berita', 'admin.berita.edit') ? 'active' : '' }}">
                    <a href="{{ route('admin.berita') }}" class="menu-link">
                        <div data-i18n="Account">All Berita</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.berita.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.berita.create') }}" class="menu-link">
                        <div data-i18n="Notifications">Add Berita</div>
                    </a>
                </li>
            </ul>
        </li>
        <li
            class="menu-item  {{ request()->routeIs('admin.galeri', 'admin.galeri.create', 'admin.galeri.edit') ? 'open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-image"></i>
                <div data-i18n="Authentications">Gallery</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item  {{ request()->routeIs('admin.galeri', 'admin.galeri.edit') ? 'active' : '' }}">
                    <a href="{{ route('admin.galeri') }}" class="menu-link">
                        <div data-i18n="Basic">All Gallery</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.galeri.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.galeri.create') }}" class="menu-link">
                        <div data-i18n="Basic">Add Gallery</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item {{ request()->routeIs('admin.message', 'admin.message.show') ? 'open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-comment"></i>
                <div data-i18n="Misc">Messages</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ request()->routeIs('admin.message', 'admin.message.show') && request()->query('status') !== 'belum_dibaca' ? 'active' : '' }}">
                    <a href="{{ route('admin.message') }}" class="menu-link">
                        <div data-i18n="Error">All Messages</div>
                    </a>
                </li>
                <li
                    class="menu-item {{ request()->routeIs('admin.message') && request()->query('status') === 'belum_dibaca' ? 'active' : '' }}">
                    <a href="{{ route('admin.message', ['status' => 'belum_dibaca']) }}" class="menu-link">
                        <div data-i18n="Under Maintenance">Unread Messages</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Misc -->
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Open Public Pages</span></li>
        <li class="menu-item">
            <a href="{{ route('home') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div data-i18n="Support">Home</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('tentang') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-info-circle"></i>
                <div data-i18n="Support">Tentang</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('berita') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="Support">Berita</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('galeri') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-image"></i>
                <div data-i18n="Support">Galeri</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('kontak') }}" target="_blank" class="menu-link">
                <i class="menu-icon tf-icons bx bx-phone"></i>
                <div data-i18n="Support">Kontak</div>
            </a>
        </li>
    </ul>
</aside>