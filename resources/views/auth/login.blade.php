@extends('adminlte::auth.login')

@section('auth_header')
    <div class="text-center">
        <h5 class="mb-0 fw-bold" style="color: #e2be6f;">♛ Hotel El Emperador</h5>
        <small class="text-muted">Ingresar al panel administrativo</small>
    </div>
@stop

@push('css')
<style>
    .login-logo,
    .register-logo {
        display: none !important;
    }
</style>
@endpush