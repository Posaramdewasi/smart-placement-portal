@php
    use App\Enums\RoleType;

    $user = Auth::user();
    $currentRoute = request()->route()?->getName() ?? '';

    $menuItems = [
        [
            'label' => 'Dashboard',
            'icon' => 'speedometer2',
            'route' => 'dashboard',
            'route_prefix' => null,
            'roles' => null,
        ],
        [
            'label' => 'Students',
            'icon' => 'mortarboard',
            'route' => 'admin.students.index',
            'route_prefix' => 'admin.students.',
            'roles' => [RoleType::SuperAdmin->value, RoleType::PlacementOfficer->value],
        ],
        [
            'label' => 'Companies',
            'icon' => 'building',
            'route' => 'admin.companies.index',
            'route_prefix' => 'admin.companies.',
            'roles' => [RoleType::SuperAdmin->value, RoleType::PlacementOfficer->value],
        ],
        [
            'label' => 'Admin Overview',
            'icon' => 'shield-lock',
            'route' => 'admin.overview',
            'route_prefix' => 'admin.overview',
            'roles' => [RoleType::SuperAdmin->value],
        ],
        [
            'label' => 'Placement Center',
            'icon' => 'briefcase',
            'route' => 'placement.overview',
            'route_prefix' => 'placement.',
            'roles' => [RoleType::SuperAdmin->value, RoleType::PlacementOfficer->value],
        ],
        [
            'label' => 'My Profile',
            'icon' => 'person',
            'route' => 'profile.edit',
            'route_prefix' => 'profile.',
            'roles' => null,
        ],
    ];

    $visibleItems = collect($menuItems)->filter(function (array $item) use ($user) {
        if ($item['roles'] === null) {
            return true;
        }

        return $user && $user->hasAnyRole($item['roles']);
    });

    $isActive = function (array $item) use ($currentRoute): bool {
        if ($item['route_prefix']) {
            return str_starts_with($currentRoute, $item['route_prefix']) || $currentRoute === $item['route'];
        }

        return $currentRoute === $item['route'];
    };
@endphp

<aside class="portal-sidebar py-3">
    <div class="px-3 mb-3 d-lg-none">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <div class="fw-semibold small">{{ $user?->name }}</div>
                <div class="text-muted" style="font-size: 0.75rem;">{{ $user?->roleLabel() }}</div>
            </div>
        </div>
    </div>

    <nav class="nav flex-column">
        @foreach ($visibleItems as $item)
            <a href="{{ route($item['route']) }}"
               class="nav-link {{ $isActive($item) ? 'active' : '' }}">
                <i class="bi bi-{{ $item['icon'] }}"></i>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="px-3 mt-4 d-none d-lg-block">
        <div class="card border-0 bg-light">
            <div class="card-body p-3">
                <div class="text-muted small mb-1">Signed in as</div>
                <div class="fw-semibold small text-truncate">{{ $user?->name }}</div>
                <span class="badge text-bg-primary mt-2">{{ $user?->roleLabel() }}</span>
            </div>
        </div>
    </div>
</aside>
