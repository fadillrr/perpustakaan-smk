<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Book;
use Filament\Tables\Columns\TextColumn;

class LatestBooks extends BaseWidget
{
    protected static ?int $sort = 2; // Urutan widget di dashboard
    protected int | string | array $columnSpan = 'full'; // Agar widget ini full-width

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Ambil 5 buku terbaru berdasarkan tanggal dibuat
                Book::query()->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('title')->label('Judul Buku'),
                TextColumn::make('author')->label('Pengarang'),
                TextColumn::make('created_at')->label('Tanggal Ditambahkan')->since(),
            ]);
    }
}