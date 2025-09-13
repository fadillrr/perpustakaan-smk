<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;
    
    protected function afterCreate(): void
    {
        $member = $this->record;

        $user = User::create([
            'name' => $member->name,
            'email' => $member->member_code . '@smk.sch.id',
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);
        $member->user_id = $user->id;
        $member->save();
    }
}
