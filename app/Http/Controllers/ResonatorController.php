<?php

namespace App\Http\Controllers;

use App\Models\Resonator;
use Illuminate\Http\Request;

class ResonatorController extends Controller
{
    public function index()
    {
        $resonators = Resonator::latest()->get();
        $resonators->map(function ($resonator) {
            $resonator->nama = $this->aesDecrypt($resonator->nama);
            $resonator->type = $this->aesDecrypt($resonator->type);
            $resonator->affiliation = $this->aesDecrypt($resonator->affiliation);
            $resonator->description = $this->aesDecrypt($resonator->description);
        });
        return view('resonators.index', compact('resonators'));
    }

    public function create()
    {
        return view('resonators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'affiliation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        // return dd($validated);

        // $validated['nama'] = $this->aesDecrypt($request->nama);
        // $validated['type'] = $this->aesDecrypt($request->type);
        // $validated['affiliation'] = $this->aesDecrypt($request->affiliation);
        // $validated['description'] = $this->aesDecrypt($request->description);

        // return dd($validated);

        // upload foto jika ada
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('resonators', 'public');
            $validated['foto'] = $path;
        }

        Resonator::create($validated);

        return redirect()->route('resonators.index')->with('success', 'Resonator berhasil ditambahkan!');
    }

    public function show($id)
    {
        $resonator = Resonator::findOrFail($id);
        $resonator->nama = $this->aesDecrypt($resonator->nama);
        $resonator->type = $this->aesDecrypt($resonator->type);
        $resonator->affiliation = $this->aesDecrypt($resonator->affiliation);
        $resonator->description = $this->aesDecrypt($resonator->description);
        return view('resonators.show', compact('resonator'));
    }

    // ✅ Tambahan untuk edit form
    public function edit($id)
    {
        $resonator = Resonator::findOrFail($id);
        $resonator->nama = $this->aesDecrypt($resonator->nama);
        $resonator->type = $this->aesDecrypt($resonator->type);
        $resonator->affiliation = $this->aesDecrypt($resonator->affiliation);
        $resonator->description = $this->aesDecrypt($resonator->description);
        return view('resonators.edit', compact('resonator'));
    }

    // ✅ Tambahan untuk update data
    public function update(Request $request, Resonator $resonator)
    {
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'affiliation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('resonators', 'public');
            $validated['foto'] = $path;
        }

        // $validated['nama'] = $this->aesDecrypt($request->nama);
        // $validated['type'] = $this->aesDecrypt($request->type);
        // $validated['affiliation'] = $this->aesDecrypt($request->affiliation);
        // $validated['description'] = $this->aesDecrypt($request->description);

        $resonator->update($validated);

        // gunakan ini (lempar model atau array param dengan key resonator)
        // return redirect()->route('resonators.show', $resonator)->with('success', 'Resonator berhasil diperbarui!');

        // upload foto jika ada
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('resonators', 'public');
            $validated['foto'] = $path;
        }

        $resonator->update($validated);

        return redirect()->route('resonators.show', $resonator->id)
            ->with('success', 'Resonator berhasil diperbarui!');
    }

    // opsional nanti untuk destroy
    public function destroy($id)
    {
        $resonator = Resonator::findOrFail($id);
        $resonator->delete();

        return redirect()->route('resonators.index')->with('success', 'Resonator berhasil dihapus!');
    }

    private function aesDecrypt($encryptedData)
    {
        // Ambil IV (16 byte pertama)
        $key = env("AES_KEY");
        $iv = env("AES_IV");

        // Dekripsi AES-256-CBC
        $decrypted = openssl_decrypt(base64_decode($encryptedData), 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);

        return $decrypted;
    }
}
