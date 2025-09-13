<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Filament\Resources\BookResource\RelationManagers;
use App\Models\Book;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\Select;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Data Buku';
    protected static ?string $pluralModelLabel = 'Data Buku';
    protected static ?string $navigationGroup = 'Manajemen Pustaka';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Judul Buku')
                    ->required(),
                TextInput::make('author')
                    ->label('Pengarang')
                    ->required(),
                TextInput::make('publisher')
                    ->label('Penerbit')
                    ->required(),
                TextInput::make('published_year')
                    ->label('Tahun Terbit')
                    ->numeric()
                    ->required(),
                TextInput::make('isbn')
                    ->label('ISBN')
                    ->unique(ignoreRecord: true)
                    ->required(),
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name') 
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('stock')
                    ->label('Stok Buku')
                    ->numeric()
                    ->required(),
                FileUpload::make('cover_path')
                    ->label('Cover Buku')
                    ->image() 
                    ->directory('covers') 
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_path')
                    ->label('Cover')
                    ->disk('public'),
                TextColumn::make('title')->label('Judul')->searchable(),
                TextColumn::make('author')->label('Pengarang')->searchable(),
                TextColumn::make('category.name')->label('Kategori')->sortable(),
                TextColumn::make('stock')->label('Stok'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
