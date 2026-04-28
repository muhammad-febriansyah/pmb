@php
    $children = $menu->descendants ?? collect();
    $hasChildren = $children->isNotEmpty();

    $currentUrl = url()->current();
    $currentRouteName = optional(request()->route())->getName();

    $isActive = function ($m) use ($currentUrl, $currentRouteName) {
        if ($m->route_name && $currentRouteName) {
            if ($m->route_name === $currentRouteName) {
                return true;
            }
            // Match prefix for nested routes (e.g. admin.mahasiswa.* under admin.mahasiswa)
            if (str_starts_with($currentRouteName, $m->route_name.'.')) {
                return true;
            }
        }
        if ($m->url && $m->url !== '#') {
            $resolved = rtrim($m->resolvedUrl(), '/');
            $cur = rtrim($currentUrl, '/');
            return $resolved === $cur;
        }
        return false;
    };

    $selfActive = $isActive($menu);
    $childActive = $children->contains(fn ($c) => $isActive($c));
    $isOpen = $childActive;
    $linkActive = $selfActive && ! $hasChildren;
@endphp

<li class="{{ $hasChildren ? 'dropdown' : '' }} {{ $isOpen ? 'show selected' : '' }}">
    <a href="{{ $hasChildren ? 'javascript:;' : $menu->resolvedUrl() }}"
       class="dropdown-toggle {{ $hasChildren ? '' : 'no-arrow' }} {{ $linkActive ? 'active' : '' }}"
       @if ($hasChildren) data-toggle="collapse" data-target="#menu-{{ $menu->id }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" @endif
       @if (! $hasChildren && $menu->target === '_blank') target="_blank" @endif>
        @if ($menu->icon)
            <span class="{{ $menu->icon }}"></span>
        @endif
        <span class="mtext">{{ $menu->title }}</span>
    </a>
    @if ($hasChildren)
        <ul class="submenu collapse {{ $isOpen ? 'show' : '' }}" id="menu-{{ $menu->id }}">
            @foreach ($children as $child)
                <li><a href="{{ $child->resolvedUrl() }}" class="{{ $isActive($child) ? 'active' : '' }}">{{ $child->title }}</a></li>
            @endforeach
        </ul>
    @endif
</li>
