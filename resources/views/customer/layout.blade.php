<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('judul', 'Petshop') - Petshop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('customer/css/customer.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/katalog.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/riwayat-pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/detail-pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/alamat.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/notifikasi.css') }}">   

    @stack('styles')
</head>

<body>

    @include('customer.komponen.navbar')

    <main class="customer-main">
        @yield('konten')
    </main>

    @include('customer.komponen.footer')

    @stack('scripts')

</body>

</html>
