<?php

namespace App\Services;

use App\Models\Plopp;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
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
            'files' => ['nullable', 'array'],
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'name' => ['required', 'string', 'max:255'],
            'text' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $filePaths = [];
        foreach (request()->file('files', []) as $file) {
            $path = $file->store('plopps', 'public');
            $filePaths[] = $path;
            Log::debug("Stored file at path: {$path}"); // Debug log
        }

        return array_merge($validator->validated(), ['file_paths' => $filePaths]);
    }

    public function save(array $data): Plopp
    {
        $plopp = new Plopp();
        $plopp->fill(Arr::only($data, ['name', 'lat', 'lng', 'text', 'file_paths']));
        $plopp->save();

        return $plopp;
    }
}
