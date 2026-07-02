<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index(Request $request)
    {
        $wards = Ward::withCount(['houses', 'readers'])->orderBy('name')->paginate(20);

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('layouts.ajax', ['content' => view('wards.index', compact('wards'))->render()]);
        }

        return view('wards.index', compact('wards'));
    }

    public function create()
    {
        return view('wards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10', 'unique:wards'],
        ]);
        Ward::create($data);
        return redirect()->route('wards.index')->with('success', 'Ward created.');
    }

    public function show(Ward $ward)
    {
        $ward->loadCount(['houses', 'readers']);
        return view('wards.show', compact('ward'));
    }

    public function edit(Ward $ward)
    {
        return view('wards.edit', compact('ward'));
    }

    public function update(Request $request, Ward $ward)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10', 'unique:wards,code,' . $ward->id],
        ]);
        $ward->update($data);
        return redirect()->route('wards.index')->with('success', 'Ward updated.');
    }

    public function destroy(Ward $ward)
    {
        $ward->delete();
        return redirect()->route('wards.index')->with('success', 'Ward deleted.');
    }

    // ---- NEW: CSV ----
    public function csv()
    {
        $wards = Ward::withCount(['houses', 'readers'])->orderBy('name')->get();
        $filename = 'wards-' . now()->format('Y-m-d') . '.csv';
        return response()->streamDownload(function () use ($wards) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Code', 'Houses', 'Readers']);
            foreach ($wards as $w) {
                fputcsv($handle, [$w->name, $w->code, $w->houses_count, $w->readers_count]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}