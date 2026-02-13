@php
    $profilePicturePath = 'storage/profile/' . Auth::user()->profile_picture;
@endphp

<ul class="nav flex-row justify-content-end order-1 order-lg-2">
    <li class="nav-item ms-lg-2">
        <a href="#" class="navbar-nav-link navbar-nav-link-icon rounded-pill" data-bs-toggle="offcanvas"
           data-bs-target="#notifications">
            <i class="ph-bell"></i>
        </a>
    </li>

    <li class="nav-item nav-item-dropdown-lg dropdown ms-lg-2">
        <a href="#" class="navbar-nav-link align-items-center rounded-pill p-1" data-bs-toggle="dropdown">
            <div>
                @if (Auth::user()->profile_picture && file_exists(public_path($profilePicturePath)))
                    <img src="{{ asset($profilePicturePath) }}" class="w-32px h-32px rounded-pill"
                         alt="Profile Picture">
                @else
                    <img src="{{ asset('assets/images/placeholders/Profile_placeholder.png') }}"
                         class="w-32px h-32px rounded-pill" alt="Default Image">
                @endif
            </div>
            <span class="d-none d-lg-inline-block mx-lg-2">{{ Auth::user()->fname }}</span>
        </a>

        <div class="dropdown-menu dropdown-menu-end">
            <a href="" class="dropdown-item">
                <i class="ph-user-circle me-2"></i>
                My profile
            </a>

            <div class="dropdown-divider"></div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <a href="{{ route('logout') }}" class="dropdown-item"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="ph-sign-out me-2"></i>
                    Logout
                </a>
            </form>
        </div>
    </li>
</ul>
