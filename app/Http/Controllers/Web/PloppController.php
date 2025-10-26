<?php

namespace App\Http\Controllers\Web;

use App\Services\PloppService;
use App\Http\Controllers\Controller;

class PloppController extends Controller
{
    public function show($ploppId, PloppService $ploppService)
    {
        $plopp = $ploppService->findById($ploppId);

        return view('plopp.show', ['plopp' => $plopp]);
    }
    
    public function store(PloppService $ploppService)
    {
        $plopp = $ploppService->save(
            $ploppService->validate()
        );

        return redirect()->route('plopp.index');
    }
}
