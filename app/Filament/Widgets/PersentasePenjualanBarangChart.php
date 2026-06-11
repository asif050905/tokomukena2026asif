<?php

namespace App\Filament\Widgets;

use App\Models\PenjualanBarang;
use Filament\Widgets\ChartWidget;

class PersentasePenjualanBarangChart extends ChartWidget
{
    protected static ?string $heading = 'Persentase Total Penjualan Tiap Barang';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = PenjualanBarang::query()
            ->join('barang', 'barang.id', '=', 'penjualan_barang.barang_id')
            ->selectRaw('barang.nama_barang as nama_barang')
            ->selectRaw('SUM(penjualan_barang.harga_jual * penjualan_barang.jml) as total_penjualan')
            ->groupBy('barang.nama_barang')
            ->orderByDesc('total_penjualan')
            ->get();

        $grandTotal = $data->sum('total_penjualan');

        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan',
                    'data' => $data->pluck('total_penjualan')->toArray(),

                    // WARNA PIE CHART PINK & BIRU
                    'backgroundColor' => [
                        '#ec4899', // pink
                        '#3b82f6', // biru
                        '#f472b6', // pink muda
                        '#60a5fa', // biru muda
                        '#db2777', // pink tua
                        '#2563eb', // biru tua
                        '#f9a8d4', // soft pink
                        '#93c5fd', // soft blue
                        '#be185d', // dark pink
                        '#1d4ed8', // dark blue
                    ],

                    // BORDER PUTIH
                    'borderColor' => '#ffffff',

                    'borderWidth' => 3,

                    // EFEK HOVER
                    'hoverOffset' => 12,
                ],
            ],

            'labels' => $data->map(function ($item) use ($grandTotal) {

                $persen = $grandTotal > 0
                    ? round(($item->total_penjualan / $grandTotal) * 100, 2)
                    : 0;

                return $item->nama_barang . ' (' . $persen . '%)';
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}