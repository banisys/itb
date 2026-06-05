@php use Illuminate\Support\Facades\Auth; @endphp
<button class="btn btn-sm dropdown-toggle login-register-{{ $layout }}" type="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <i class="it it-user-login"></i>
    <span class="text-truncate">{{ Auth::user()->name }}</span>
</button>
<div class="dropdown-menu dropdown-menu-{{ $layout }}">
    <a class="dropdown-item" href="{{ route(Auth::user()->group . '.index') }}">داشبورد</a>
    @if (Auth::user()->group === 'admin')
        <a class="dropdown-item" href="{{ route('admin.cachekeys.delete-current') }}">حذف کش این صفحه</a>
    @endif
    <div role="separator" class="dropdown-divider"></div>

    @if(Auth::user()->group !== 'seller')
        <a class="dropdown-item"

           href="{{ route(Auth::user()->group . '.logout') }}"

        >خروج</a>
    @else
        <logout-seller-mixin>
            <template slot-scope='{logout}'>
                <a class="dropdown-item" @click="logout">خروج</a>
            </template>
        </logout-seller-mixin>
    @endif
</div>