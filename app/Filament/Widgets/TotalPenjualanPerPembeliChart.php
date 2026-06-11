<?php

namespace App\Filament\Widgets;

use App\Models\Penjualan;
use Filament\Widgets\ChartWidget;

class TotalPenjualanPerPembeliChart extends ChartWidget
{
    protected static ?string $heading = 'Total Penjualan Per Pembeli';

    protected function getData(): array
    {
        $data = Penjualan::query()
            ->join('pembeli', 'pembeli.id', '=', 'penjualan.pembeli_id')
            ->join('penjualan_barang', 'penjualan_barang.penjualan_id', '=', 'penjualan.id')
            ->selectRaw('pembeli.nama_pembeli as nama_pembeli')
            ->selectRaw('SUM(penjualan_barang.harga_jual * penjualan_barang.jml) as total_penjualan')
            ->groupBy('pembeli.nama_pembeli')
            ->orderByDesc('total_penjualan')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan',
                    'data' => $data->pluck('total_penjualan')->toArray(),
                ],
            ],
            'labels' => $data->pluck('nama_pembeli')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}