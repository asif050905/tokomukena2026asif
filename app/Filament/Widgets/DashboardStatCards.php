<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

// tambahan
use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Penjualan;
use App\Models\Coa;
use App\Models\Pembeli;
use Illuminate\Support\Number;

class DashboardStatCards extends BaseWidget
{
    protected function getStats(): array
    {

        return [
            Stat::make('Total Pembeli', Pembeli::count())
                ->description('Jumlah pembeli terdaftar')
            ,
            Stat::make('Total Transaksi', Penjualan::count())
                ->description('Jumlah transaksi')
            ,
            Stat::make('Total Penjualan', rupiah(
                        Penjualan::query()
                        ->where('status', 'bayar') // Filter hanya yang statusnya 'bayar'
                        ->sum('tagihan')
                    ))
                ->description('Jumlah transaksi terbayar')
            ,
            Stat::make('Total Keuntungan', rupiah(
                Penjualan::query()
                ->join('penjualan_barang', 'penjualan.id', '=', 'penjualan_barang.penjualan_id') 
                ->where('status', 'bayar') // Filter hanya yang statusnya 'bayar'
                ->selectRaw('SUM((penjualan_barang.harga_jual - penjualan_barang.harga_beli) * penjualan_barang.jml) as total_penjualan') // Perhitungan total penjualan
                ->value('total_penjualan') // Ambil hasil perhitungan
            ))
                ->description('Jumlah keuntungan')
            ,
        ];
    }
}