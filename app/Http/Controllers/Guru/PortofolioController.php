<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    private function currentGuru(): Guru
    {
        return Guru::with([
            'user',
            'jabatan',
        ])
            ->where('user_id', auth()->id())
            ->firstOrFail();
    }

    public function index(Request $request)
    {
        $guru = $this->currentGuru();
        
        $search = $request->input('search');
        $filterType = $request->input('filter_type', 'all');

        $achievements = $guru->achievements ?? [];
        $certifications = $guru->certifications ?? [];

        if ($search) {
            $achievements = array_filter($achievements, function ($item) use ($search) {
                return stripos($item['title'], $search) !== false || 
                       (isset($item['description']) && stripos($item['description'], $search) !== false);
            });
            $certifications = array_filter($certifications, function ($item) use ($search) {
                return stripos($item['name'], $search) !== false || 
                       stripos($item['issuer'], $search) !== false;
            });
        }

        if ($filterType === 'pencapaian') {
            $certifications = [];
        } elseif ($filterType === 'sertifikasi') {
            $achievements = [];
        }

        return view('guru.portofolio', compact('guru', 'achievements', 'certifications', 'search', 'filterType'));
    }

    public function storePencapaian(Request $request)
    {
        $validated = $request->validate([
            'judul_pencapaian' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'deskripsi' => 'nullable|string|max:500',
            'bukti_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $guru = $this->currentGuru();
        $achievements = $guru->achievements ?? [];

        $filePath = null;
        if ($request->hasFile('bukti_file')) {
            $filePath = $request->file('bukti_file')->store('portofolio/pencapaian', 'public');
        }

        // Mapping to existing DB structure
        $achievements[] = [
            'id' => uniqid(),
            'title' => $validated['judul_pencapaian'],
            'year' => $validated['tahun'],
            'description' => $validated['deskripsi'] ?? null,
            'bukti_file' => $filePath,
        ];

        $guru->update(['achievements' => $achievements]);

        return redirect()->route('guru.portofolio.index')
            ->with('success', 'Pencapaian berhasil ditambahkan.');
    }

    public function deletePencapaian(Request $request)
    {
        $validated = $request->validate([
            'achievement_id' => 'required|string',
        ]);

        $guru = $this->currentGuru();
        $achievements = $guru->achievements ?? [];

        // Hapus file fisik jika ada
        $achievementToDelete = collect($achievements)->firstWhere('id', $validated['achievement_id']);
        if ($achievementToDelete && isset($achievementToDelete['bukti_file'])) {
            Storage::disk('public')->delete($achievementToDelete['bukti_file']);
        }

        $achievements = array_filter($achievements, function ($item) use ($validated) {
            return $item['id'] !== $validated['achievement_id'];
        });

        $guru->update(['achievements' => array_values($achievements)]);

        return redirect()->route('guru.portofolio.index')
            ->with('success', 'Pencapaian berhasil dihapus.');
    }

    public function storeSertifikasi(Request $request)
    {
        $validated = $request->validate([
            'nama_sertifikasi' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after:tanggal_terbit',
            'url_kredensial' => 'nullable|url|max:255',
            'bukti_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $guru = $this->currentGuru();
        $certifications = $guru->certifications ?? [];

        $filePath = null;
        if ($request->hasFile('bukti_file')) {
            $filePath = $request->file('bukti_file')->store('portofolio/sertifikasi', 'public');
        }

        // Mapping to existing DB structure
        $certifications[] = [
            'id' => uniqid(),
            'name' => $validated['nama_sertifikasi'],
            'issuer' => $validated['penerbit'],
            'issued_date' => $validated['tanggal_terbit'],
            'expires_date' => $validated['tanggal_kadaluarsa'] ?? null,
            'credential_url' => $validated['url_kredensial'] ?? null,
            'bukti_file' => $filePath,
        ];

        $guru->update(['certifications' => $certifications]);

        return redirect()->route('guru.portofolio.index')
            ->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function deleteSertifikasi(Request $request)
    {
        $validated = $request->validate([
            'certification_id' => 'required|string',
        ]);

        $guru = $this->currentGuru();
        $certifications = $guru->certifications ?? [];

        // Hapus file fisik jika ada
        $certificationToDelete = collect($certifications)->firstWhere('id', $validated['certification_id']);
        if ($certificationToDelete && isset($certificationToDelete['bukti_file'])) {
            Storage::disk('public')->delete($certificationToDelete['bukti_file']);
        }

        $certifications = array_filter($certifications, function ($item) use ($validated) {
            return $item['id'] !== $validated['certification_id'];
        });

        $guru->update(['certifications' => array_values($certifications)]);

        return redirect()->route('guru.portofolio.index')
            ->with('success', 'Sertifikasi berhasil dihapus.');
    }
}
