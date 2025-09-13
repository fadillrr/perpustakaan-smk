<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MemberResource\Pages;
use App\Filament\Resources\MemberResource\RelationManagers;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BadgeColumn;
use App\Models\StudentData; 
use Filament\Forms\Set;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Anggota';
    protected static ?string $pluralModelLabel = 'Anggota';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            TextInput::make('member_code')
                ->label('NIM/NIS Siswa')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function (Set $set, ?string $state) {
                    if ($state) {
                        $student = StudentData::where('nim', $state)->first();
                        if ($student) {
                            $set('name', $student->name);
                            $set('class_major', $student->class);
                        } else {
                            $set('name', '');
                            $set('class_major', '');
                        }
                    }
                }),
            TextInput::make('name')
                ->label('Nama Lengkap')
                ->readOnly(), 
            TextInput::make('class_major')
                ->label('Kelas')
                ->readOnly(), 
            Textarea::make('address')->label('Alamat'),
            TextInput::make('contact')->label('Kontak (No. HP)'),
            FileUpload::make('photo_path')->label('Foto Anggota')->image()->disk('public')->directory('photos'),
            Select::make('status')->options(['aktif' => 'Aktif', 'non-aktif' => 'Non-Aktif'])->required()->default('aktif'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('member_code')->label('NIS/NIM/NIP')->searchable(),
                TextColumn::make('name')->label('Nama Lengkap')->searchable(),
                TextColumn::make('class_major')->label('Kelas/Jurusan'),
                BadgeColumn::make('status')
                    ->colors([
                        'success' => 'aktif',
                        'danger' => 'non-aktif',
                    ]),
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
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }
}
