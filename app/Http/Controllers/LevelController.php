<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Http\Requests\LevelStoreRequest;

class LevelController extends Controller
{
    public function index() {
        $levels = Level::orderBy('name')->get();
        return view('levels.index', compact('levels'));
    }

    public function create() { return view('levels.create'); }

    public function store(LevelStoreRequest $request) {
        Level::create($request->validated());
        return redirect()->route('levels.index')->with('ok', 'Niveau créé.');
    }
}
