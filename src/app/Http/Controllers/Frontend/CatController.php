<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatController extends Controller
{
    public function index()
    {
        $cats = Cat::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('frontend.customer.cat.index', compact('cats'));
    }

    public function create()
    {
        return view('frontend.customer.cat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'breed' => 'required|max:100',
            'age' => 'required|integer|min:0',
            'age_type' => 'required|in:month,year',
            'gender' => 'required|in:male,female',
            'weight' => 'required|numeric|min:0',
            'health_condition' => 'nullable',
            'special_note' => 'nullable',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('cats', 'public');
        }

        $data = $request->only([
        'name',
        'breed',
        'age',
        'age_type',
        'gender',
        'weight',
        'health_condition',
        'special_note',
    ]);

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('cats', 'public');
    }

    $cat->update($data);

        return redirect()->route('customer.cats.index')
            ->with('success', 'Data kucing berhasil ditambahkan.');
    }

    public function edit(Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        return view('frontend.customer.cat.edit', compact('cat'));
    }

    public function update(Request $request, Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        $request->validate([
            'name' => 'required|max:100',
            'breed' => 'required|max:100',
            'age' => 'required|integer|min:0',
            'age_type' => 'required|in:month,year',
            'gender' => 'required|in:male,female',
            'weight' => 'required|numeric|min:0',
            'health_condition' => 'nullable',
            'special_note' => 'nullable',
        ]);

        $cat->update($request->only([
            'name',
            'breed',
            'age',
            'age_type',
            'gender',
            'weight',
            'health_condition',
            'special_note',
        ]));

        return redirect()->route('customer.cats.index')
            ->with('success', 'Data kucing berhasil diperbarui.');
    }

    public function destroy(Cat $cat)
    {
        abort_if($cat->user_id !== Auth::id(), 403);

        $cat->delete();

        return back()->with('success', 'Data kucing berhasil dihapus.');
    }
}