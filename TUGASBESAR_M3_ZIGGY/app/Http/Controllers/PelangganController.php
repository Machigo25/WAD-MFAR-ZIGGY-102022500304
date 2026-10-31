<?php

amespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function simpan(Request $request)
    {
        $pelanggan = Pelanggan::find(1);

        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:100',
            'nohp'     => 'required|string|max:20',
            'password' => ($pelanggan ? 'nullable' : 'required') . '|string|min:6',
        ]);

        // Kalau password dikosongkan saat edit, jangan diubah
        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($pelanggan) {
            $pelanggan->update($data);
        } else {
            $pelanggan = new Pelanggan($data);
            $pelanggan->id = 1;
            $pelanggan->save();
        }

        return redirect()->route('alamat.index')
            ->with('success', 'Profil berhasil disimpan!');
    }
}
