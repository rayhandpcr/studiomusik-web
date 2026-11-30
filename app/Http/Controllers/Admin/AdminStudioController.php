<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminStudioController extends Controller
{
    /**
     * Display a listing of studios.
     */
    public function index(Request $request): View
    {
        $query = Studio::query();

        // Cari Studio Berdasarkan Nama
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter Status
        if ($status = $request->input('status')) {
            if (in_array($status, ['aktif', 'nonaktif'])) {
                $query->where('status', $status);
            }
        }

        $studios = $query->orderBy('name')->paginate(10)->withQueryString();

        $isCreating = $request->has('create');
        $editingStudio = null;

        if (! $isCreating) {
            if ($editId = $request->query('edit')) {
                $editingStudio = Studio::find($editId);
            }

            if (! $editingStudio && $studios->isNotEmpty()) {
                $editingStudio = $studios->first();
            }
        }

        return view('admin.studios.index', compact('studios', 'editingStudio', 'isCreating'));
    }

    /**
     * Store a newly created studio in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'price_per_hour' => 'required',
            'capacity' => 'required|string|max:50',
            'area' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'facilities' => 'nullable|string',
            'operational_hours' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $cleanPrice = (int) preg_replace('/[^0-9]/', '', (string) $request->price_per_hour);
        if ($cleanPrice <= 0) {
            $cleanPrice = 70000;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'studio_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $imagePath = 'images/' . $filename;
        }

        $facilities = $request->facilities ?? 'AC, 2 mic, 3 speaker, 1 gitar listrik, 1 gitar bass, 1 keyboard, 1 drum';

        $studio = Studio::create([
            'name' => $request->name,
            'price_per_hour' => $cleanPrice,
            'capacity' => $request->capacity,
            'area' => $request->area ?: '24 m²',
            'status' => $request->status,
            'facilities' => $facilities,
            'description' => $facilities,
            'operational_hours' => $request->operational_hours ?: 'Setiap hari · 09.00–23.59',
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.studios.index', ['edit' => $studio->id])
            ->with('success', "Studio baru {$studio->name} berhasil ditambahkan.");
    }

    /**
     * Update the specified studio in storage.
     */
    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'price_per_hour' => 'required',
            'capacity' => 'required|string|max:50',
            'area' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'facilities' => 'nullable|string',
            'operational_hours' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $cleanPrice = (int) preg_replace('/[^0-9]/', '', (string) $request->price_per_hour);
        if ($cleanPrice <= 0) {
            $cleanPrice = $studio->price_per_hour;
        }

        $data = [
            'name' => $request->name,
            'price_per_hour' => $cleanPrice,
            'capacity' => $request->capacity,
            'area' => $request->area ?: ($studio->area ?: '24 m²'),
            'status' => $request->status,
            'facilities' => $request->facilities,
            'description' => $request->facilities ?: $studio->description,
            'operational_hours' => $request->operational_hours ?: ($studio->operational_hours ?: 'Setiap hari · 09.00–23.59'),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'studio_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['image'] = 'images/' . $filename;
        }

        $studio->update($data);

        return redirect()->route('admin.studios.index', ['edit' => $studio->id])
            ->with('success', "Perubahan data {$studio->name} berhasil disimpan.");
    }

    /**
     * Toggle status active/nonactive for studio.
     */
    public function toggleStatus(Studio $studio): RedirectResponse
    {
        $newStatus = $studio->status === 'aktif' ? 'nonaktif' : 'aktif';
        $studio->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status {$studio->name} berhasil {$statusLabel}.");
    }
}
