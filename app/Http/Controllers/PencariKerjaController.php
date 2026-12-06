<?php

namespace App\Http\Controllers;

use App\Models\PencariKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PencariKerjaController extends Controller
{
    private array $pelatihan = [
        'Komputer dan Administrasi Perkantoran',
        'Menjahit',
        'Tata Boga',
        'Tata Rias',
        'Otomotif',
        'Pengelasan',
        'Desain Grafis',
        'Pembuatan Aneka Roti dan Kue',
    ];

    public function landing()
    {
        return view('landing', ['totalPencari' => PencariKerja::count()]);
    }

    public function formCekNik()
    {
        return view('pencari.ceknik', ['hasil' => null, 'nik' => '']);
    }

    public function cekNik(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
        ]);

        $hasil = PencariKerja::where('nik', $data['nik'])->first();

        return view('pencari.ceknik', [
            'hasil' => $hasil,
            'nik' => $data['nik'],
        ]);
    }

    public function dashboardUser()
    {
        $pendaftaran = auth()->user()->pencariKerjas()->latest()->get();
        return view('user.dashboard', compact('pendaftaran'));
    }

    public function dashboardPetugas()
    {
        $total = PencariKerja::count();
        $menunggu = PencariKerja::where('status_kepala_dusun', 'Menunggu')->count();
        $disetujui = PencariKerja::where('status_kepala_dusun', 'Disetujui')->count();
        $terbaru = PencariKerja::latest()->take(6)->get();

        return view('petugas', compact('total', 'menunggu', 'disetujui', 'terbaru'));
    }

    public function index(Request $request)
    {
        $query = PencariKerja::query();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($builder) use ($q) {
                $builder->where('nama', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('bidang_pelatihan', 'like', "%{$q}%");
            });
        }

        $pencari = $query->latest()->paginate(12)->withQueryString();
        return view('pencari.index', compact('pencari'));
    }

    public function create()
    {
        return view('pencari.create', ['pelatihan' => $this->pelatihan]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePencari($request);
        $data['user_id'] = auth()->id();
        $data['status_kepala_dusun'] = 'Menunggu';

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-pencari', 'public');
        }

        $pencari = PencariKerja::create($data);

        return redirect()->route('user.pencari.show', $pencari)
            ->with('success', 'Pendaftaran berhasil disimpan. Cetak bukti untuk mendapatkan tanda tangan Kepala Dusun.');
    }

    private function validatePencari(Request $request, ?PencariKerja $pencari = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'no_kk' => ['required', 'digits:16'],
            'nik' => ['required', 'digits:16', Rule::unique('pencari_kerjas', 'nik')->ignore($pencari?->id)],
            'no_hp_wa' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'ijazah_terakhir' => ['required', 'string', 'max:100'],
            'usia' => ['required', 'integer', 'min:1', 'max:120'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'pekerjaan_sebelumnya' => ['nullable', 'string', 'max:255'],
            'lama_bekerja' => ['nullable', 'string', 'max:100'],
            'bidang_pelatihan' => ['required', Rule::in($this->pelatihan)],
            'foto' => ['nullable', 'image', 'max:2048'],
            'keterangan' => ['nullable', 'string'],
            'tanggal_pengisian' => ['required', 'date'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari 16 angka.',
            'nik.unique' => 'NIK ini sudah terdaftar. Silakan hubungi petugas jika perlu perubahan data.',
        ]);
    }

    public function showUser(PencariKerja $pencari)
    {
        abort_unless($pencari->user_id === auth()->id(), 403);
        return view('pencari.show', compact('pencari'));
    }

    public function show(PencariKerja $pencari)
    {
        return view('pencari.show', compact('pencari'));
    }

    public function edit(PencariKerja $pencari)
    {
        return view('pencari.edit', ['pencari' => $pencari, 'pelatihan' => $this->pelatihan]);
    }

    public function update(Request $request, PencariKerja $pencari)
    {
        $data = $this->validatePencari($request, $pencari);

        if ($request->hasFile('foto')) {
            if ($pencari->foto) {
                Storage::disk('public')->delete($pencari->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-pencari', 'public');
        }

        $pencari->update($data);
        return redirect()->route('petugas.pencari.show', $pencari)->with('success', 'Data berhasil diperbarui.');
    }

    public function updateStatus(Request $request, PencariKerja $pencari)
    {
        $data = $request->validate([
            'status_kepala_dusun' => ['required', Rule::in(['Menunggu', 'Disetujui', 'Ditolak'])],
            'nama_kepala_dusun' => ['nullable', 'string', 'max:150'],
            'catatan_petugas' => ['nullable', 'string', 'max:1000'],
        ]);

        $pencari->update($data);
        return back()->with('success', 'Status administrasi berhasil diperbarui. Pastikan persetujuan sesuai dokumen yang sudah ditandatangani secara langsung.');
    }

    public function buktiUser(PencariKerja $pencari)
    {
        abort_unless($pencari->user_id === auth()->id(), 403);
        return view('pencari.bukti', compact('pencari'));
    }

    public function bukti(PencariKerja $pencari)
    {
        return view('pencari.bukti', compact('pencari'));
    }

    public function whatsappUser(PencariKerja $pencari)
    {
        abort_unless($pencari->user_id === auth()->id(), 403);
        return $this->sendWhatsapp($pencari);
    }

    public function whatsapp(PencariKerja $pencari)
    {
        return $this->sendWhatsapp($pencari);
    }

    private function sendWhatsapp(PencariKerja $pencari)
    {
        $message = "Bukti Pendaftaran SIAP KERJA\nNama: {$pencari->nama}\nBidang Pelatihan: {$pencari->bidang_pelatihan}\nStatus Kepala Dusun: {$pencari->status_kepala_dusun}\nSilakan bawa bukti pendaftaran untuk proses administrasi.";
        $phone = preg_replace('/\D+/', '', $pencari->no_hp_wa);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return redirect()->away('https://wa.me/' . $phone . '?text=' . urlencode($message));
    }

    public function destroy(PencariKerja $pencari)
    {
        if ($pencari->foto) {
            Storage::disk('public')->delete($pencari->foto);
        }

        $pencari->delete();
        return redirect()->route('petugas.pencari.index')->with('success', 'Data pendaftar berhasil dihapus.');
    }
}
