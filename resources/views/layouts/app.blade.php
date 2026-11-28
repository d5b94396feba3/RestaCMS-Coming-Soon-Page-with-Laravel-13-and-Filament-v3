<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>

<body class="bg-stone-950 text-slate-800 font-sans antialiased selection:bg-brand-orange selection:text-white" x-data="appStore">

    <!-- Top Announcement & Main Sticky Header -->
    @include('partials.header')

    <!-- Mobile Navigation Drawer -->
    @include('partials.mobile-menu')

    <!-- Olive Garden Step 1 Order Setup Drawer -->
    @include('partials.modals.order-setup')

    <!-- Quick Order Category & Item Browser Drawer -->
    @include('partials.modals.quick-order-menu')

    <!-- Item Customization Modal -->
    @include('partials.modals.customize-item')

    <!-- Slide-over Cart Drawer -->
    @include('partials.modals.cart-drawer')

    <!-- Interactive Checkout Form Modal -->
    @include('partials.modals.checkout')

    <!-- Main Content Area -->
    <main class="{{ Request::is('/') || Request::is('home') || Request::is('checkout/success*') ? 'bg-stone-950' : 'bg-white text-slate-900' }}">
        @yield('content')
    </main>

    <!-- Site Footer -->
    @include('partials.footer')

</body>
</html>