<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanResource\Pages;
use App\Filament\Resources\LoanResource\RelationManagers;
use App\Models\Loan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;
use App\Models\Book; 
use Carbon\Carbon; 

class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Peminjaman';
    protected static ?string $pluralModelLabel = 'Peminjaman';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Select::make('member_id')
                ->relationship('member', 'name')
                ->label('Nama Anggota')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('book_id')
                ->relationship(
                    name: 'book',
                    titleAttribute: 'title',
                    modifyQueryUsing: fn (Builder $query) => $query->where('stock', '>', 0)
                )
                ->label('Judul Buku')
                ->searchable()
                ->preload()
                ->required(),

            DatePicker::make('loan_date')
                ->label('Tanggal Pinjam')
                ->default(now())
                ->required(),

            DatePicker::make('due_date')
                ->label('Tanggal Jatuh Tempo')
                ->default(now()->addDays(7))
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')->label('Anggota')->searchable(),
                TextColumn::make('book.title')->label('Buku')->searchable(),
                TextColumn::make('due_date')->label('Jatuh Tempo')->date('d M Y'),
                BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'Dipinjam',
                        'success' => 'Dikembalikan',
                        'danger' => 'Terlambat',
                    ]),
                TextColumn::make('fine_amount')->label('Denda')->money('IDR'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('Return Book')
                ->label('Kembalikan')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Loan $record): bool => $record->status === 'Dipinjam')
                ->action(function (Loan $record) {
                    $fine = 0;
                    if (Carbon::now()->greaterThan($record->due_date)) {
                        $lateDays = Carbon::now()->diffInDays($record->due_date);
                        $fine = $lateDays * 500; 
                    }

                    $record->update([
                        'return_date' => now(),
                        'status' => 'Dikembalikan',
                        'fine_amount' => $fine,
                    ]);

                    Book::find($record->book_id)->increment('stock');
                }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoans::route('/'),
            'create' => Pages\CreateLoan::route('/create'),
            'edit' => Pages\EditLoan::route('/{record}/edit'),
        ];
    }
}
