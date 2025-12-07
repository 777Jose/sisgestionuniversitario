@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
    @stack('css')
    <style type="text/css">
    .zoomP {
        /* Aumentamos la anchura y altura durante 2 segundos */
        transition: width 1.15s, height 1.15s, transform 1.15s;
        -moz-transition: width 1.15s, height 1.15s, -moz-transform 1.15s;
        -webkit-transition: width 1.15s, height 1.15s, -webkit-transform 1.15s;
        -o-transition: width 1.15s, height 1.15s, -o-transform 1.15s;
        border: 1px solid #dec0de;
        box-shadow: #dd8622 0px 5px 5px 0px;
    }

    .zoomP:hover {
        /* Transformamos el elemento al pasar el mouse por encima al doble de
        su tamaño con scale(2). */
        transform: scale(1.05); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
        -webkit-transform: scale(1.05);
        -moz-transform: scale(1.05);
        -o-transform: scale(1.05);
    }
</style>
    @yield('css')
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">

        {{-- Preloader Animation (fullscreen mode) --}}
        @if($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Left Main Sidebar --}}
        @if(!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Content Wrapper --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Right Control Sidebar --}}
        @if($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')
    @if( (($mensaje = Session::get('mensaje')) && ($icono = Session::get('icono'))) )
        <script>
            Swal.fire({
                position: 'top-end',
                icon: '{{ $icono }}',
                title: '{{ $mensaje }}',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif
@stop
