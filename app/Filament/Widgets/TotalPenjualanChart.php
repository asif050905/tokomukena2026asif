<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

// tambahan untuk akses ke model
use App\Models\Penjualan;

class TotalPenjualanChart extends ChartWidget
{
    protected static ?string $heading = 'Total Penjualan'; //judul widget chart

    protected function getData(): array
    {
        // Ambil data total penjualan berdasarkan rumus (harga_jual - harga_beli) * jumlah
        $data = Penjualan::query()
            ->join('penjualan_barang', 'penjualan.id', '=', 'penjualan_barang.penjualan_id')
            ->join('barang', 'penjualan_barang.barang_id', '=', 'barang.id')
            ->where('penjualan.status', 'bayar') // Hanya status 'bayar'
            ->selectRaw('barang.nama_barang, SUM(penjualan_barang.harga_jual * penjualan_barang.jml) as total_penjualan')
            ->groupBy('barang.nama_barang')
            ->get()
            ->map(function ($penjualan) {
                return [
                    'nama_barang' => $penjualan->nama_barang,
                    'total_penjualan' => $penjualan->total_penjualan,
                ];
            });
            // dd($data); // untuk melihat data sebelum dikirim ke chart

        // Pastikan data ada sebelum dikirim ke chart
        if ($data->isEmpty()) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Mengembalikan data dalam format yang dibutuhkan untuk chart
        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan',
                    'data' => $data->pluck('total_penjualan')->toArray(), // Data untuk chart
                    'backgroundColor' => '#36A2EB',
                ],
            ],
            'labels' => $data->pluck('nama_barang')->toArray(), // Label untuk sumbu X
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
