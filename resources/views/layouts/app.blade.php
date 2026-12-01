<!DOCTYPE html>
<html lang="en" class="vh-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Detailed Comment: Critical layout styles are inlined to prevent FOUC before the Vite stylesheet loads */
        body {
            opacity: 0;
            transition: opacity 0.15s ease-in;
        }

        body.loaded {
            opacity: 1;
        }

        #admin_sidebar {
            width: 16rem;
            flex: 0 0 auto;
            height: 100%;
            background-color: #007F9F;
            transition: width 0.2s ease;
        }

        #admin_sidebar .nav .active {
            background-color: white !important;
            font-weight: bold;
        }

        #admin_sidebar .nav a:hover {
            background-color: white !important;
        }

        #management_sidebar.nav .active {
            background-color: #e9ecef !important;
            font-weight: bold;
        }

        #patients_queue_table::-webkit-scrollbar {
            width: 6px;
        }

        #patients_queue_table::-webkit-scrollbar-thumb {
            background-color: #cbd5e0;
            border-radius: 10px;
        }

        .ui-autocomplete {
            z-index: 2000 !important;
            background-color: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            max-height: 200px;
            overflow-y: auto;
            width: 500px;
            color: black;
        }

        .ui-autocomplete li {
            list-style: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .ui-helper-hidden-accessible {
            border: 0;
            clip: rect(0 0 0 0);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
        }

        #consul_sidebar .nav-link.active {
            background-color: whitesmoke;
        }

        .select2-container .select2-selection--single {
            /* Detailed Comment: Match input height using the shared border-width token from resources/css/app.css */
            height: calc(1.5em + 0.75rem + 2 * var(--app-input-border-width, 1px)) !important;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        #admin-main-content {
            position: relative;
            min-width: 0;
            transition: opacity 0.15s ease;
        }

        #page-restriction-overlay {
            position: fixed;
            top: 0;
            left: var(--sidebar-width, 16rem);
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;

            background: rgba(0, 0, 0, 0.90);
        }

        #page-restriction-overlay button {
            min-width: 160px;
            padding: 10px 30px;
        }

        /*
        |--------------------------------------------------------------------------
        | Dashboard chart styles
        |--------------------------------------------------------------------------
        */

        #fpe_soap_chart,
        #enlistment_chart,
        #verification_chart {
            width: 100%;
            min-width: 0;
        }

        #fpe_soap_chart {
            height: 350px;
        }

        #enlistment_chart {
            height: 300px;
        }

        .dashboard-chart-card {
            min-width: 0;
            overflow: hidden;
        }

        .dashboard-chart-bar {
            transition: height 0.2s ease;
        }

        @media (max-width: 768px) {
            #page-restriction-overlay {
                left: 0;
            }

            #fpe_soap_chart {
                height: 300px;
            }

            #enlistment_chart {
                height: 250px;
            }
        }
    </style>

    {{-- Detailed Comment: Bootstrap, Font Awesome, DataTables, Select2, and app-specific styles/scripts are still loaded through Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="vh-100 overflow-hidden" id="{{ $bodyId ?? '' }}">

    {{-- Detailed Comment: App shell pins the sidebar and inset content card to the viewport height --}}
    <div class="d-flex h-100 app-shell">
        @include('components.sidebar')

        <div class="app-inset">
            <x-navbar />

            <main id="admin-main-content" class="flex-grow-1 overflow-auto p-3">
                <div class="container-fluid p-0 h-100">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Detailed Comment: Page-specific styles (swapped by PJAX; <style> tags apply from body) --}}
    <div id="pjax-styles">@stack('styles')</div>

    <div id="pjax-modals">@stack('modals')</div>

    {{-- Detailed Comment: Page-specific scripts --}}
    <div id="pjax-scripts">@stack('scripts')</div>

    {{-- Detailed Comment: Global token restriction overlay styling is retained; the script import is intentionally omitted because resources/js/token-overlay.js does not exist --}}

    <script>
        // Detailed Comment: Reveal page once styles are loaded to prevent FOUC
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });
    </script>

</body>

</html>
