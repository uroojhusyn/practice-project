{{--
    This file is kept for backward compatibility only.
    Admin dashboard: resources/views/admin/dashboard.blade.php
    User  dashboard: resources/views/user/dashboard.blade.php
--}}
@if (auth()->check() && auth()->user()->isAdmin())
    @php redirect()->route('admin.dashboard')->send(); @endphp
@elseif (auth()->check())
    @php redirect()->route('user.dashboard')->send(); @endphp
@else
    @php redirect()->route('home')->send(); @endphp
@endif
