<?php

namespace App\Filament\Resources\Dokans\Pages;

use App\Filament\Resources\Dokans\DokanResource;
use App\Mail\DokanRequestApproval;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Override;

class EditDokan extends EditRecord
{
    protected static string $resource = DokanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    #[Override]
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data["status"] == "approved"){
            // $password = rand(10000,99999); //9874
            $password = Str::random(6);
            $data["password"] = Hash::make($password); //dfghio$%^&*ytfdfghiooiuytr
            Mail::to($data["email"])->send(new DokanRequestApproval($data, $password));
        }
        return parent::mutateFormDataBeforeSave($data);
    }
}

