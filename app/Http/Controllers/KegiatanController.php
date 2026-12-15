<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pesan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function publicIndex()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('public.index', compact('kegiatans'));
    }

    public function publicDaftar()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('public.daftar', compact('kegiatans'));
    }

    public function publicProfil()
    {
        $totalKegiatan = Kegiatan::count();
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();
        return view('public.profil', compact('totalKegiatan', 'kegiatans'));
    }

    public function kirimPesan(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:100',
            'kontak'            => 'required|string|max:100',
            'kegiatan_diminati' => 'nullable|string|max:255',
            'pesan'             => 'required|string',
        ]);

        Pesan::create($validated);

        return back()->with('success_pesan', 'Pesan kamu berhasil terkirim! Admin akan segera meninjaunya.');
    }

    public function index()
    {
        $kegiatans = Kegiatan::latest()->get();
        $pesans = Pesan::latest()->get();
        return view('kegiatan.index', compact('kegiatans', 'pesans'));
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_kegiatan' => 'required|string|max:255',
            'hari'          => 'required|string|max:50',
            'waktu'         => 'required|string|max:50',
            'pembina'       => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
        }

        Kegiatan::create($validated);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('kegiatan.show', compact('kegiatan'));
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $validated = $request->validate([
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_kegiatan' => 'required|string|max:255',
            'hari'          => 'required|string|max:50',
            'waktu'         => 'required|string|max:50',
            'pembina'       => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
        }

        $kegiatan->update($validated);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        if ($kegiatan->gambar) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }
        $kegiatan->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus.');
    }

    public function hapusPesan($id)
    {
        Pesan::findOrFail($id)->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Pesan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $kegiatans = Kegiatan::all();
        $pdf = Pdf::loadView('kegiatan.pdf', compact('kegiatans'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-kegiatan-ekstrakurikuler.pdf');
    }
}