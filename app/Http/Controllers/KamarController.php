<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_kamar' => 'required|string|max:50',
            'tipe'       => 'required|string|max:30',
            'ukuran'     => 'required|string|max:20',
            'harga'      => 'required|integer|min:0',
            'fasilitas'  => 'nullable|string',
            'gambar'     => 'nullable|string|max:100',
        ];
    }

    // Publik
    public function index()
    {
        $kamar = Kamar::orderBy('id')->get();
        return view('kamar.index', compact('kamar'));
    }

    public function detail()
    {
        $kamar = Kamar::orderBy('id')->get();
        return view('kamar.detail', compact('kamar'));
    }

    // Wajib login
    public function admin()
    {
        $kamar = Kamar::orderBy('id')->get();
        $stats = [
            'total'    => $kamar->count(),
            'termurah' => $kamar->min('harga'),
            'termahal' => $kamar->max('harga'),
        ];
        return view('kamar.admin', compact('kamar', 'stats'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        Kamar::create($request->validate($this->rules()));

        return redirect()->route('kamar.admin')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $kamar->update($request->validate($this->rules()));

        return redirect()->route('kamar.admin')
            ->with('success', 'Data kamar berhasil diubah.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()->route('kamar.admin')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
