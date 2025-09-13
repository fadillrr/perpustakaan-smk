<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;

class LibraryStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Jumlah Judul Buku', Book::count())
                ->description('Total judul buku yang terdaftar')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('success'),

            Stat::make('Jumlah Anggota', Member::count())
                ->description('Total anggota perpustakaan')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Buku Sedang Dipinjam', Loan::where('status', 'Dipinjam')->count())
                ->description('Jumlah buku yang belum kembali')
                ->descriptionIcon('heroicon-m-arrow-up-on-square-stack')
                ->color('warning'),

            Stat::make('Buku Terlambat', Loan::where('status', 'Dipinjam')->where('due_date', '<', now())->count())
                ->description('Pinjaman yang melewati jatuh tempo')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}