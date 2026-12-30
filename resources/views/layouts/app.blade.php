<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/w.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ @filemtime(public_path('css/layout.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/modern-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nexora-select.css') }}?v={{ @filemtime(public_path('css/nexora-select.css')) ?: time() }}">
    <link rel="stylesheet" href="{{ asset('css/nexora-date.css') }}?v={{ @filemtime(public_path('css/nexora-date.css')) ?: time() }}">
    @stack('styles')
    @unless(request()->routeIs('dashboard', 'superadmin.dashboard', 'superadmindashboard'))
    <link rel="stylesheet" href="{{ asset('css/hostinger-ui.css') }}?v={{ @filemtime(public_path('css/hostinger-ui.css')) ?: time() }}">
    @endunless
    <script>
        try {
            if (sessionStorage.getItem('wk_sb_collapsed') === '1' && window.innerWidth >= 768) {
                document.documentElement.classList.add('wk-sb-collapsed');
            }
        } catch (e) {}
    </script>
</head>
<body>

<div class="d-flex">
    {{-- Desktop Sidebar (hidden on mobile) --}}
    <div class="d-none d-md-flex align-items-start">
        @include('layouts.sidebar')
    </div>

    <div class="content flex-grow-1">
        <div class="app-shell-card">
            @include('layouts.header')
            {{-- Mobile NavBar (visible only on mobile) --}}
            <div class="d-md-none">
                @include('layouts.mobile_nav')
            </div>

            <div class="main p-3">
                {{-- Alert box area --}}
                <div class="alert-container" id="alertBox"></div>
                
                {{-- Page content --}}
                @yield('content')
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/layout.js') }}?v={{ @filemtime(public_path('js/layout.js')) ?: time() }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Global AJAX concurrency limiter to prevent MySQL connection bursts on shared hosting
(function() {
    if (!window.jQuery || window.__ajaxQueueInstalled) return;
    window.__ajaxQueueInstalled = true;
    const MAX_CONCURRENT = 2;
    let activeCount = 0;
    const queue = [];
    const origAjax = $.ajax;
    function runNext() {
        while (activeCount < MAX_CONCURRENT && queue.length > 0) {
            const item = queue.shift();
            activeCount++;
            origAjax.apply($, item.args)
                .always(function() {
                    activeCount--;
                    runNext();
                })
                .then(item.dfd.resolve, item.dfd.reject);
        }
    }
    $.ajax = function() {
        const dfd = $.Deferred();
        queue.push({ args: arguments, dfd: dfd });
        runNext();
        return dfd.promise();
    };
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script src="{{ asset('js/nexora-select.js') }}?v={{ @filemtime(public_path('js/nexora-select.js')) ?: time() }}"></script>
<script src="{{ asset('js/nexora-date.js') }}?v={{ @filemtime(public_path('js/nexora-date.js')) ?: time() }}"></script>

{{-- Auto Logout Script --}}


<!-- Idle Timeout Warning Modal -->




@stack('scripts')
</body>
</html>
