<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use App\Http\Requests\StoreTahunAjaranRequest;
use App\Http\Requests\UpdateTahunAjaranRequest;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaran = TahunAjaran::query()

            // Search
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('tahunajaran', 'like', '%' . $request->search . '%');
            })

            // Filter Status
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            ->orderByDesc('status')
            ->orderByDesc('tahunajaran')
            ->paginate(10)
            ->withQueryString();

        return view('tahun-ajaran.index', compact('tahunAjaran'));
    }

    public function create()
    {
        return view('tahun-ajaran.create');
    }

    public function store(StoreTahunAjaranRequest $request)
    {
        $data = $request->validated();

        // Pastikan status boolean
        $data['status'] = $request->boolean('status');

        if ($data['status']) {
            TahunAjaran::where('status', true)->update(['status' => false]);
        }

        TahunAjaran::create($data);

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan!');
    }

    public function show(TahunAjaran $tahunAjaran)
    {
        return view('tahun-ajaran.show', compact('tahunAjaran'));
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(UpdateTahunAjaranRequest $request, TahunAjaran $tahunAjaran)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');

        if ($data['status']) {
            TahunAjaran::where('status', true)
                ->where('id', '!=', $tahunAjaran->id)
                ->update(['status' => false]);
        }

        $tahunAjaran->update($data);

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->status) {
            return redirect()
                ->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran aktif tidak dapat dihapus.');
        }

        $tahunAjaran->delete();

        return redirect()
            ->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
