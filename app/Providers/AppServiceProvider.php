<?php

namespace App\Providers;

use App\Models\Meja;
use App\Models\Pesanan;
use App\Support\Keranjang;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Halaman admin POS yang dibuka tanpa login diarahkan ke layar PIN
        Authenticate::redirectUsing(fn () => route('kasir.masuk'));

        // Di view: @rp($harga) -> Rp 20.000
        Blade::directive('rp', fn ($angka) => "<?php echo 'Rp ' . number_format($angka, 0, ',', '.'); ?>");

        // Data header customer: daftar meja, isi keranjang, dan pesanan yang masih jalan
        View::composer('layouts.pos', function ($view) {
            $pesananAktif = Pesanan::whereIn('nomor_pesanan', session('pesananku', []))
                ->whereNotIn('status', ['selesai'])
                ->latest('id')
                ->first();

            $view->with([
                'daftarMeja' => Meja::orderBy('id')->pluck('nama_meja'),
                'mejaDipilih' => session('meja'),
                'jumlahKeranjang' => Keranjang::isi()->sum('jumlah'),
                'pesananAktif' => $pesananAktif,
            ]);
        });
    }
}
