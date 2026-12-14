@extends('layouts.master')
@section('content')
    <!-- Page-content -->
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">
                    <h5 class="text-16">{{$judul}}</h5>
                </div>
                <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                    <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                        <a href="{{route('customer/list')}}" class="text-slate-400 dark:text-zink-200">Manage Kontak</a>
                    </li>
                    <li class="text-slate-700 dark:text-zink-100">{{$judul}}</li>
                </ul>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
                <div class="xl:col-span-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-4 text-15 grow">Informasi umum</h6>
                            <form id="applyLeave" action="{{ route('customer/update') }}" method="POST">
                                @csrf
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-12">
                                <input type="hidden" name="kode" id="kode" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->kode }}">
                                    <div class="xl:col-span-3">
                                        <div>
                                            <label for="gelar" class="inline-block mb-2 text-base font-medium">Nama Lengkap *</label>
                                            <select name="gelar" id="gelar" class="leave_type form-input border-slate-200 focus:outline-none focus:border-custom-500" data-choices="" data-choices-search-false="">
                                                <option value="{{ $bar->gelar }}">{{ $bar->gelar }}</option>
                                                <option value="Bapak">Bapak</option>
                                                <option value="Nona">Nona</option>
                                                <option value="Ibu">Ibu</option>

                                            </select>

                                        </div>
                                    </div>
                                    <div class="xl:col-span-9">
                                        <div>
                                            <label for="full_name" class="inline-block mb-2 text-base font-medium">.</label>
                                            <input type="text" name="full_name" id="full_name" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->nama_customer }}">

                                        </div>
                                    </div>
                                    <div class="xl:col-span-3">
                                        <div>
                                            <label for="identitas" class="inline-block mb-2 text-base font-medium">Identitas</label>
                                            <select name="identitas" id="identitas" class="leave_type form-input border-slate-200 focus:outline-none focus:border-custom-500" data-choices="" data-choices-search-false="">
                                                <option value="{{ $bar->identitas }}">{{ $bar->identitas }}</option>
                                                <option value="ktp">KTP</option>
                                                <option value="passport">Passport</option>
                                                <option value="sim">SIM</option>

                                            </select>

                                        </div>
                                    </div>

                                    <div class="xl:col-span-9">
                                        <div>
                                            <label for="identitasNumber" class="inline-block mb-2 text-base font-medium">Nomor Identitas</label>
                                            <input type="text" name="identitasNumber" id="identitasNumber" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->identitasNumber }}">
                                        </div>
                                    </div>

                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                                            <input type="text" name="email" id="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->email }}">
                                        </div>
                                    </div>

                                    <div class="xl:col-span-12">
                                        <div>
                                            <label for="nama_perusahaan" class="inline-block mb-2 text-base font-medium">Nama Perusahaan</label>
                                            <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->nama_perusahaan }}">
                                        </div>
                                    </div>

                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="telepon" class="inline-block mb-2 text-base font-medium">Nomor Telepon</label>
                                            <input type="text" name="telepon" id="telepon" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->telepon }}">
                                        </div>
                                    </div>

                                    <div class="xl:col-span-6">
                                        <div>
                                            <label for="npwp" class="inline-block mb-2 text-base font-medium">NPWP</label>
                                            <input type="text" name="npwp" id="npwp" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" value="{{ $bar->npwp }}">
                                        </div>
                                    </div>

                                    <div class="md:col-span-2 xl:col-span-12">
                                        <div>
                                            <label for="billing_address" class="inline-block mb-2 text-base font-medium">Alamat Penagihan</label>
                                            <textarea name="billing_address" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 @error('billing_address') is-invalid @enderror" rows="3">{{ $bar->alamat }}</textarea>
                                            @error('billing_address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="md:col-span-2 xl:col-span-12">
                                        <div class="relative inline-block w-10 mr-2 align-middle transition duration-200 ease-in">
                                            <!-- <input type="checkbox" name="customSoftSwitch" id="customSoftSwitch" class="absolute block transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer size-5 border-slate-200 dark:border-zink-600 bg-white/80 dark:bg-zink-400 peer/published checked:bg-custom-500 dark:checked:bg-custom-500 ltr:checked:right-0 rtl:checked:left-0 checked:border-custom-100 dark:checked:border-custom-900 arrow-none checked:bg-none"> -->
                                            <input type="checkbox" name="customSoftSwitch" id="customSoftSwitch" class="absolute block transition duration-300 ease-linear border-2 rounded-full appearance-none cursor-pointer size-5 border-slate-200 dark:border-zink-600 bg-white/80 dark:bg-zink-400 peer/published checked:bg-custom-500 dark:checked:bg-custom-500 ltr:checked:right-0 rtl:checked:left-0 checked:border-custom-100 dark:checked:border-custom-900 arrow-none checked:bg-none" {{ trim($bar->alamat) == trim($bar->shipping_address) ? 'checked' : '' }}>
                                            <label for="customSoftSwitch" class="block h-5 overflow-hidden duration-300 ease-linear border rounded-full cursor-pointer cursor-pointertransition border-slate-200 dark:border-zink-500 bg-slate-200 dark:bg-zink-600 peer-checked/published:bg-custom-100 dark:peer-checked/published:bg-custom-900 peer-checked/published:border-custom-100 dark:peer-checked/published:border-custom-900"></label>
                                        </div>
                                        <label for="customSoftSwitch" class="inline-block text-base font-medium">Alamat penagihan sama dengan alamat pengiriman?</label>
                                    </div>

                                    <div id="show-invoices" class="md:col-span-2 xl:col-span-12" style="{{ trim($bar->alamat) == trim($bar->shipping_address) ? 'display:none;' : '' }}">
                                        <div>
                                            <label for="shipping_address" class="inline-block mb-2 text-base font-medium">Alamat Pengiriman</label>
                                            <textarea name="shipping_address" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200 @error('shipping_address') is-invalid @enderror" rows="3">{{ $bar->shipping_address }}</textarea>
                                            @error('shipping_address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 mt-4">
                                    <a href="{{route('customer/list')}}" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-700 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Batalkan</a>
                                    <!-- <button type="reset" id="reset_btn" class="text-red-500 bg-white btn hover:text-red-500 hover:bg-red-100 focus:text-red-500 focus:bg-red-100 active:text-red-500 active:bg-red-100 dark:bg-zink-700 dark:hover:bg-red-500/10 dark:focus:bg-red-500/10 dark:active:bg-red-500/10">Cancel</button> -->
                                    <button type="submit" id="apply_leave" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

@section('script')
    <script>

        function toggleShippingAddress() {
            if ($("#customSoftSwitch").is(":checked")) {
                $("#show-invoices").hide();
            } else {
                $("#show-invoices").show();
            }
        }

        $(document).ready(function () {
            // Jalankan saat halaman pertama kali load
            toggleShippingAddress();
            // Jalankan saat switch di klik
            $("#customSoftSwitch").on("change", function () {
                toggleShippingAddress();
            });

        });

    </script>
@endsection
@endsection











