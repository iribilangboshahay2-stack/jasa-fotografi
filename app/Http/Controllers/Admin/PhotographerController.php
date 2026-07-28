<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photographer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotographerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Photographer::query();

        if ($request->filled('search')) {

            $query->where(
                'name',
                'ILIKE',
                '%' . $request->search . '%'
            );

        }

        $photographers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.photographers.index',
            compact('photographers')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.photographers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:100',

            'specialization' => 'required|string|max:100',

            'phone' => [
                'required',
                'regex:/^[0-9]{10,15}$/'
            ],

            'email' => 'required|email|unique:photographers,email',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'status' => 'required|boolean',

            'phone.regex' => 'Nomor telepon hanya boleh terdiri dari 10-15 digit angka.',
        ]);

        if($request->hasFile('photo')){

            $validated['photo'] = $request
                ->file('photo')
                ->store('photographers','public');

        }

        Photographer::create($validated);

        return redirect()
            ->route('admin.photographers.index')
            ->with('success','Photographer berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Photographer $photographer)
    {
        return view(
            'admin.photographers.edit',
            compact('photographer')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Photographer $photographer)
    {
        $validated = $request->validate(

            [

                'name' => 'required|string|max:100',

                'specialization' => 'required|string|max:100',

                'phone' => [
                    'required',
                    'regex:/^[0-9]{10,15}$/'
                ],

                'email' => 'required|email|unique:photographers,email,' . $photographer->id,

                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

                'status' => 'required|boolean',

            ],

            [

                'phone.regex' => 'Nomor telepon hanya boleh terdiri dari 10-15 digit angka.',

            ]

        );

        if ($request->hasFile('photo')) {

            if (
                $photographer->photo &&
                Storage::disk('public')->exists($photographer->photo)
            ) {

                Storage::disk('public')->delete($photographer->photo);

            }

            $validated['photo'] = $request
                ->file('photo')
                ->store('photographers', 'public');

        }

        $photographer->update($validated);

        return redirect()
            ->route('admin.photographers.index')
            ->with('success', 'Data photographer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Photographer $photographer)
    {
        $photographer->delete();

        return redirect()
            ->route('admin.photographers.index')
            ->with('success', 'Photographer berhasil dihapus.');
    }

    public function trash()
    {
        $photographers = Photographer::onlyTrashed()
            ->latest()
            ->paginate(10);

        return view(
            'admin.photographers.trash',
            compact('photographers')
        );
    }

    public function restore($id)
    {
        $photographer = Photographer::onlyTrashed()
            ->findOrFail($id);

        $photographer->restore();

        return redirect()
            ->route('admin.photographers.trash')
            ->with('success', 'Photographer berhasil dipulihkan.');
    }
}
