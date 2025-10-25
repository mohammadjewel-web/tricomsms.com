<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            TRICOMSMS
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="link-icon" data-feather="box"></i>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>
            <li class="nav-item nav-category">Retailer Package Service</li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('service') }}" role="button" aria-expanded="false" aria-controls="emails">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Add Service</span>
                </a>
                <a class="nav-link" href="{{ route('manage.service') }}" role="button" aria-expanded="false" aria-controls="emails">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Manage Service</span>
                </a>
            </li>
            <li class="nav-item nav-category">Corporate Package Service</li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('service.two') }}" role="button" aria-expanded="false" aria-controls="emails">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Add Service</span>
                </a>
                <a class="nav-link" href="{{ route('manage.service.two') }}" role="button" aria-expanded="false" aria-controls="emails">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Manage Service</span>
                </a>
            </li>

        </ul>
    </div>
</nav>
