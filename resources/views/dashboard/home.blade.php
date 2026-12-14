@extends('layouts.master')

@section('content')
<!-- Page-content -->
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">

                </div>
                <
            </div>
            <div class="grid grid-cols-12 2xl:grid-cols-12 gap-x-5 min-h-[70vh] place-items-center text-center">
    <div class="col-span-12 md:order-1 xl:col-span-8 2xl:col-span-12 flex flex-col items-center justify-center">
        <h5 class="mb-2 text-lg font-semibold">Selamat Datang {{ Session::get('name') }}</h5>


        <!-- Teks utama -->
        <h2 class="text-3xl md:text-3xl font-bold text-gray-800 mt-5 mb-5">
            TEST PIM
        </h2>

        <!-- Logo besar di bawah teks -->
           <img src="{{ asset('assets/images/delivery-1.png') }}" alt="Logo Company"
                class="w-80 md:w-[24rem] h-auto mt-4 opacity-95 hover:opacity-100 transition-all duration-300 transform hover:scale-105">

    </div>
</div>


        </div>
        <!-- container-fluid -->
    </div>
<!-- End Page-content -->
@section('script')

    <script src="{{ URL::to('assets/js/pages/dashboards-hr.init.js') }}"></script>
@endsection
@endsection
