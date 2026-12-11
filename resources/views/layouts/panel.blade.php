@extends('adminlte::page')

@section('title')
    @yield('page_title', 'Inicio') | Hotel El Emperador
@stop

@section('content_header')
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <p class="text-muted small mb-1">Hotel El Emperador · Laravel 12 / AdminLTE 4</p>
            <h1 class="h3 mb-0">@yield('page_heading', 'Panel')</h1>
        </div>
    </div>
@stop

@section('content')
    @yield('page_content')
@stop

@section('footer')
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <span>Hotel El Emperador · Espinar, Cusco</span>
        <span>Laravel 12 + AdminLTE 4</span>
    </div>
@stop

@push('css')
<style>
    .main-sidebar,
    .app-sidebar {
        background-color: #14111d !important;
        border-right: 1px solid rgba(226, 190, 111, 0.18);
    }

    .brand-link,
    .sidebar-brand {
        background-color: #14111d !important;
        border-bottom: 1px solid rgba(226, 190, 111, 0.18) !important;
        display: flex !important;
        align-items: center !important;
        padding: 0.75rem 1rem !important;
        overflow: hidden;
        white-space: nowrap;
    }

    .brand-link img,
    .sidebar-brand img,
    .emperador-brand-img {
        display: none !important;
    }

    .brand-link .brand-text,
    .sidebar-brand .brand-text,
    .emperador-brand-text {
        color: #e2be6f !important;
        font-weight: 700;
        letter-spacing: 0.08em;
        font-size: 1.05rem;
        line-height: 1.2;
        white-space: nowrap;
    }

    .nav-header {
        color: #e2be6f !important;
    }

    .nav-sidebar .nav-link.active,
    .sidebar-menu .nav-link.active {
        background-color: rgba(226, 190, 111, 0.16) !important;
        color: #ffffff !important;
    }

    .card {
        border-radius: 0.75rem;
    }

    .stat-icon {
        width: 3rem;
        height: 3rem;
        display: grid;
        place-items: center;
        border-radius: 0.8rem;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }
</style>
@endpush