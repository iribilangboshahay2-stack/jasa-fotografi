<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageCategory;

use Illuminate\Http\Request;

class PackageCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PackageCategory::query();

        if ($request->filled('search')) {

            $query->where(
                'category_name',
                'ILIKE',
                '%' . $request->search . '%'
            );

        }

        $categories = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.package_categories.index',
            compact('categories')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.package_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
        'category_name' => 'required|string|max:100|unique:package_categories,category_name',
        'description'   => 'nullable|string',
        'status'        => 'required|boolean',
    ]);

    PackageCategory::create($validated);

    return redirect()
        ->route('admin.package-categories.index')
        ->with('success', 'Kategori paket berhasil ditambahkan.');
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
    public function edit(PackageCategory $packageCategory)
    {
        return view(
            'admin.package_categories.edit',
            compact('packageCategory')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PackageCategory $packageCategory)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:100|unique:package_categories,category_name,' . $packageCategory->id,
            'description'   => 'nullable|string',
            'status'        => 'required|boolean',
        ]);

        $packageCategory->update($validated);

        return redirect()
            ->route('admin.package-categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PackageCategory $packageCategory)
    {
        $packageCategory->delete();

        return redirect()
            ->route('admin.package-categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }   

    public function trash()
    {
        $categories = PackageCategory::onlyTrashed()
            ->latest()
            ->paginate(10);

        return view(
            'admin.package_categories.trash',
            compact('categories')
        );
    }   

    public function restore($id)
    {
        $category = PackageCategory::onlyTrashed()
            ->findOrFail($id);

        $category->restore();

        return redirect()
            ->route('admin.package-categories.trash')
            ->with('success', 'Kategori berhasil dipulihkan.');
    }
}
