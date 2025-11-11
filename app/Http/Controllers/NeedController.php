<?php

namespace App\Http\Controllers;

use App\Models\{Need, Student};
use App\Http\Requests\NeedStoreRequest;

class NeedController extends Controller
{
    public function index()
    {
        $needs = Need::with('student')->latest()->paginate(20);
        return view('needs.index', compact('needs'));
    }

    public function create()
    {
        return view('needs.create', [
            'students' => Student::orderBy('last_name')->get()
        ]);
    }

    public function store(NeedStoreRequest $request)
    {
        Need::create($request->validated());
        return redirect()->route('needs.index')->with('ok','Besoin enregistré.');
    }
}
