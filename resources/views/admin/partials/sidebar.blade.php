<aside class="admin-side">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">CODIB <span>مدیریت</span></a>

    <a class="nav {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">داشبورد</a>

    <div class="group-label">صندوق ورودی</div>
    <a class="nav {{ request()->routeIs('admin.requests*') ? 'active' : '' }}" href="{{ route('admin.requests') }}">درخواست‌های پروژه</a>
    <a class="nav {{ request()->routeIs('admin.messages*') ? 'active' : '' }}" href="{{ route('admin.messages') }}">پیام‌های تماس</a>

    @foreach (config('admin.resources') as $key => $res)
        @if ($key === 'menu_items')
            <div class="group-label">محتوا</div>
        @elseif ($key === 'settings')
            <div class="group-label">پیکربندی</div>
        @endif
        <a class="nav {{ request()->route('resource') === $key ? 'active' : '' }}"
           href="{{ route('admin.resource.index', $key) }}">{{ $res['title'] }}</a>
    @endforeach

    <div style="margin-top:auto;padding-top:24px">
        <a class="nav {{ request()->routeIs('admin.password*') ? 'active' : '' }}" href="{{ route('admin.password') }}">تغییر رمز عبور</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="nav">خروج از حساب</button>
        </form>
    </div>
</aside>
