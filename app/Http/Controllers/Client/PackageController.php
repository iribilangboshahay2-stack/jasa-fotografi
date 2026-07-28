<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('packageCategory')
            ->active()
            ->orderBy('package_name')
            ->paginate(9);

        return view(
            'client.packages.index',
            compact('packages')
        );
    }

    public function show(Package $package)
    {
        $package->load('packageCategory');

        return view(
            'client.packages.show',
            compact('package')
        );
    }
}