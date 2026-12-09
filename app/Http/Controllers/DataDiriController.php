<?php

namespace App\Http\Controllers;

use App\Http\Requests\DataDiri\EditRequest;
use App\Models\DataDiri;
use Illuminate\Support\Facades\Storage;

class DataDiriController extends Controller
{
    public function tentang()
    {
        $dataDiri = DataDiri::firstOrCreate(
            ['user_id' => auth()->id()],
            ['kewarganegaraan' => 'WNI']
        );

        return view('portofolio.tentang', compact('dataDiri'));
    }

    public function edit(string $id)
    {
        $dataDiri = DataDiri::findOrFail($id);
        abort_unless($dataDiri->user_id === auth()->id(), 403);

        return view('portofolio.dataDiri.edit', compact('dataDiri'));
    }

    public function update(EditRequest $request, DataDiri $dataDiri)
    {
        abort_unless($dataDiri->user_id === auth()->id(), 403);

        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            if ($dataDiri->foto && Storage::disk('public')->exists($dataDiri->foto)) {
                Storage::disk('public')->delete($dataDiri->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-profil', 'public');
        }

        $dataDiri->update($data);

        return redirect()->back()->with('success', 'Data diri berhasil diperbarui!');
    }
}