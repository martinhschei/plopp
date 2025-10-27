<?php

namespace App\Services;

use App\Models\Plopp;
use Illuminate\Support\Facades\Validator;

class PloppService
{
    public function findById($ploppId): ?Plopp
    {
        return Plopp::find($ploppId);
    }

    public function validate()
    {
        $validator = Validator::make(request()->all(), [
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'type' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:255'],
            'meta' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return $validator->validated();
    }

    public function save(array $data): Plopp
    {
        $plopp = new Plopp();
        $plopp->fill($data);
        $plopp->save();

        return $plopp;
    }
}
