<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

// tambahan akses ke model 
use App\Models\Penjualan;
// menggunakan komponen carbon
use Carbon\Carbon;

class PenjualanPerBulanChart extends ChartWidget
{
    protected static ?string $heading = null; //biarkan karrena akan kita override di bawah
    public function getHeading(): string
    {
        return 'Penjualan Per Bulan ' . date('Y');
    }

    protected function getData(): array
    {
        // Tahun yang ingin ditampilkan
        $year = now()->year;

        // Ambil data total penjualan berdasarkan rumus (harga_jual - harga_beli) * jumlah
        $orders = Penjualan::query()
            ->join('penjualan_barang', 'penjualan.id', '=', 'penjualan_barang.penjualan_id')
            ->join('barang', 'penjualan_barang.barang_id', '=', 'barang.id')
            ->where('penjualan.status', 'bayar') // Hanya status 'bayar'
            ->whereYear('penjualan.tgl', $year)
            ->selectRaw('MONTH(penjualan.tgl) as month, SUM(penjualan_barang.harga_jual * penjualan_barang.jml) as total_penjualan')
            ->groupBy('month')
            ->pluck('total_penjualan', 'month');
            // dd($data); // untuk melihat data sebelum dikirim ke chart

         // Siapkan semua bulan (1–12)
         $allMonths = collect(range(1, 12));

         // Gabungkan semua bulan dengan hasil orders
        $data = $allMonths->map(function ($month) use ($orders) {
            return $orders->get($month, 0);
        });

        $labels = $allMonths->map(function ($month) {
            return Carbon::create()->month($month)->locale('id')->translatedFormat('F'); // Januari, Februari, ...
        });

        // Mengembalikan data dalam format yang dibutuhkan untuk chart
        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan',
                    'data' => $data, // Data untuk chart
                    'backgroundColor' => '#36A2EB',
                ],
            ],
            'labels' => $labels, // Label untuk sumbu X
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
