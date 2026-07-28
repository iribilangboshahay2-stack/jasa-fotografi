<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageCategory;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Package::with('packageCategory');

        if($request->filled('search')){

            $query->where('package_name','ILIKE','%'.$request->search.'%');

        }

        $packages = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.packages.index',
            compact('packages')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PackageCategory::where('status', true)
                        ->orderBy('category_name')
                        ->get();

        return view(
            'admin.packages.create',
            compact('categories')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'package_category_id' => 'required|exists:package_categories,id',

            'package_name' => 'required|string|max:100',

            'description' => 'required|string',

            'price' => 'required|numeric|min:0',

            'duration' => 'required|integer|min:1',

            'edited_photo' => 'required|integer|min:0',

            'max_people' => 'required|integer|min:1',

            'delivery_day' => 'required|integer|min:1',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'status' => 'required|boolean',

        ]);

        if ($request->hasFile('thumbnail')) {

            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('packages', 'public');

        }

        Package::create($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket berhasil ditambahkan.');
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
    public function edit(Package $package)
    {
        $categories = PackageCategory::where('status', true)
                        ->orderBy('category_name')
                        ->get();

        return view(
            'admin.packages.edit',
            compact('package', 'categories')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([

            'package_category_id' => 'required|exists:package_categories,id',

            'package_name' => 'required|string|max:100',

            'description' => 'required|string',

            'price' => 'required|numeric|min:0',

            'duration' => 'required|integer|min:1',

            'edited_photo' => 'required|integer|min:0',

            'max_people' => 'required|integer|min:1',

            'delivery_day' => 'required|integer|min:1',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'status' => 'required|boolean',

        ]);

        if ($request->hasFile('thumbnail')) {

            if ($package->thumbnail &&
                Storage::disk('public')->exists($package->thumbnail)) {

                Storage::disk('public')->delete($package->thumbnail);

            }

            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('packages', 'public');
        }

        $package->update($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    public function trash()
    {
        $packages = Package::onlyTrashed()
            ->with('packageCategory')
            ->paginate(10);

        return view(
            'admin.packages.trash',
            compact('packages')
        );
    }

    public function restore($id)
    {
        $package = Package::onlyTrashed()->findOrFail($id);

        $package->restore();

        return redirect()
            ->route('admin.packages.trash')
            ->with('success','Paket berhasil dipulihkan.');
    }    

}
