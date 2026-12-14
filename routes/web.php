<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterEkspedisiController;

/** for side bar menu active */
function set_active($route) {
    if (is_array($route )){
        return in_array(Request::path(), $route) ? 'active' : '';
    }
    return Request::path() == $route ? 'active' : '';
}
/** for side bar menu show */
function set_show($route) {
    if (is_array($route )){
        return in_array(Request::path(), $route) ? 'show' : '';
    }
    return Request::path() == $route ? 'show' : '';
}


Route::get('/', function () {
    return view('auth.login');
});

Route::group(['middleware' => ['auth']], function ()
{
    Route::get('home',function()
    {

        return view('dashboard.home');
    });

});

Auth::routes();

Route::group(['namespace' => 'App\Http\Controllers\Auth'],function()
{
    // -----------------------------login----------------------------------------//
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate');
        Route::get('/logout', 'logout')->name('logout');
        Route::get('logout/page', 'logoutPage')->name('logout/page');

    });

    // ------------------------------ register ----------------------------------//
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'register')->name('register');
        Route::get('/registerAdmin', 'registerAdmin')->name('registerAdmin');
        Route::post('/register','storeUser')->name('register');
    });

});

Route::group(['namespace' => 'App\Http\Controllers'],function()
{

    Route::middleware('auth')->prefix('customer/')->group(function () {
        Route::controller(CustomerController::class)->group(function () {
            Route::get('list', 'customerList')->name('customer/list'); //list customer
            Route::get('create', 'createCustomer')->name('customer/create'); // add new Customer page
            Route::post('save', 'customerSaveRecord')->name('customer/save'); // save Customer record
            Route::get('edit/{id}', 'customerEdit')->name('customer/edit'); // edit Customer record
            Route::get('show/{id}', 'customerShow')->name('customer/show'); // show Customer record
            Route::post('update', 'customerUpdateRecord')->name('customer/update'); // update Customer record
            Route::post('delete', 'customerDeleteRecord')->name('customer/delete'); // delete Customer record


        });
    });

    Route::middleware('auth')->prefix('expedisi/')->group(function () {
        Route::controller(MasterExpedisiController::class)->group(function () {
                Route::get('list', 'expedisiList')->name('expedisi/list'); // master expedisi list
                Route::post('save', 'expedisiSaveRecord')->name('expedisi/save'); // save master expedisi record
                Route::post('delete', 'expedisiDeleteRecord')->name('expedisi/delete'); // delete master expedisi record

        });
    });

    Route::middleware('auth')->prefix('produk/')->group(function () {
        Route::controller(MasterProdukController::class)->group(function () {
                Route::get('list', 'produkList')->name('produk/list'); // master produk list
                Route::post('save', 'produkSaveRecord')->name('produk/save'); // save master produk record
                Route::post('delete', 'produkDeleteRecord')->name('produk/delete'); // delete master produk record

        });
    });

    Route::middleware('auth')->prefix('penjualan/')->group(function () {
        Route::controller(PenjualanController::class)->group(function () {
                Route::get('list', 'penjualanList')->name('penjualan/list'); // penjualan list
                Route::get('create', 'penjualanCreate')->name('penjualan/create'); // penjualan create
                Route::get('show/{id}', 'penjualanShow')->name('penjualan/show'); // penjualan show
                Route::post('save', 'penjualanSaveRecord')->name('penjualan/save'); // save penjualan record
                Route::post('delete', 'penjualanDeleteRecord')->name('penjualan/delete'); // delete penjualan record

        });
    });

    Route::middleware('auth')->prefix('surat/')->group(function () {
        Route::controller(SuratPesananController::class)->group(function () {
                Route::get('list', 'suratList')->name('surat/list'); // master surat jalan list
                Route::post('save', 'suratSaveRecord')->name('surat/save'); // save surat jalan record
                Route::post('delete', 'suratDeleteRecord')->name('surat/delete'); // delete surat jalan record

        });
    });


});
