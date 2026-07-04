<header class="kk-navbar">

    <div class="kk-navbar-left">

        <button
            class="kk-menu-toggle"
            id="kkMenuToggle">

            <i class="ti ti-menu-2"></i>

        </button>

        <div>

            <h3 class="kk-page-title">

                @yield('title')

            </h3>

            <small class="text-muted">

                @yield('subtitle')

            </small>

        </div>

    </div>

    <div class="kk-navbar-right">

        <div class="kk-profile">

            <div class="kk-avatar">

                {{ strtoupper(substr(Auth::user()?->name ?? 'A',0,1)) }}

            </div>

            <div>

                <div class="kk-user-name">

                    {{ Auth::user()?->name ?? 'Administrator' }}

                </div>

                <small class="text-muted">

                    {{ ucfirst(Auth::user()?->role ?? 'Admin') }}

                </small>

            </div>

        </div>

    </div>

</header>