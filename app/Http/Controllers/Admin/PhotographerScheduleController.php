<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographerSchedule;
use App\Models\Photographer;
use Illuminate\Http\Request;

class PhotographerScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PhotographerSchedule::with('photographer');

        if ($request->filled('search')) {

            $query->whereHas('photographer', function ($q) use ($request) {

                $q->where(
                    'name',
                    'ILIKE',
                    '%' . $request->search . '%'
                );

            });

        }

        $schedules = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.photographer-schedules.index',
            compact('schedules')
        );
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $photographers = Photographer::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.photographer-schedules.create',
            compact('photographers')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'photographer_id' => 'required|exists:photographers,id',

            'schedule_date' => 'required|date',

            'start_time' => 'required',

            'end_time' => 'required|after:start_time',

            'schedule_status' => 'required|in:available,booked,off',

            'notes' => 'nullable|string'

        ]);

        $overlap = PhotographerSchedule::where('photographer_id', $validated['photographer_id'])
            ->where('schedule_date', $validated['schedule_date'])
            ->whereNull('deleted_at')
            ->where(function ($query) use ($validated) {

                $query->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);

            })
            ->exists();

        if ($overlap) {

            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Jadwal photographer bertabrakan dengan jadwal yang sudah ada.'
                ]);

        }

        PhotographerSchedule::create($validated);

        return redirect()
            ->route('admin.photographer-schedules.index')
            ->with('success','Jadwal berhasil ditambahkan.');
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
    public function edit(PhotographerSchedule $photographerSchedule)
    {
        $photographers = Photographer::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.photographer-schedules.edit',
            compact(
                'photographerSchedule',
                'photographers'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        PhotographerSchedule $photographerSchedule
    )
    {
        $validated = $request->validate(

            [

                'photographer_id'=>'required|exists:photographers,id',

                'schedule_date'=>'required|date',

                'start_time'=>'required',

                'end_time'=>'required|after:start_time',

                'schedule_status'=>'required|in:available,booked,off',

                'notes'=>'nullable|string',

            ],

            [

                'photographer_id.required'=>'Photographer wajib dipilih.',

                'schedule_date.required'=>'Tanggal wajib diisi.',

                'start_time.required'=>'Jam mulai wajib diisi.',

                'end_time.required'=>'Jam selesai wajib diisi.',

                'end_time.after'=>'Jam selesai harus lebih besar dari jam mulai.',

            ]

        );

        $overlap = PhotographerSchedule::where(
                'photographer_id',
                $validated['photographer_id']
            )
            ->where(
                'schedule_date',
                $validated['schedule_date']
            )
            ->where('id','!=',$photographerSchedule->id)
            ->where(function($query) use($validated){

                $query->where(
                    'start_time',
                    '<',
                    $validated['end_time']
                )
                ->where(
                    'end_time',
                    '>',
                    $validated['start_time']
                );

            })
            ->exists();

        if($overlap){

            return back()

                ->withInput()

                ->withErrors([

                    'start_time'=>'Jadwal bertabrakan dengan jadwal lain.'

                ]);

        }

        $photographerSchedule->update($validated);

        return redirect()

            ->route('admin.photographer-schedules.index')

            ->with('success','Jadwal berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PhotographerSchedule $photographerSchedule)
    {
        $photographerSchedule->delete();

        return redirect()
            ->route('admin.photographer-schedules.index')
            ->with('success', 'Jadwal berhasil dipindahkan ke sampah.');
    }

    public function trash()
    {
        $schedules = PhotographerSchedule::onlyTrashed()
            ->with('photographer')
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view(
            'admin.photographer-schedules.trash',
            compact('schedules')
        );
    }    

    public function restore($id)
    {
        PhotographerSchedule::onlyTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('admin.photographer-schedules.trash')
            ->with('success', 'Jadwal berhasil dipulihkan.');
    }
}
