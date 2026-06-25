@extends('layouts.app')

@section('title', 'Portofolio Guru')

@section('content')
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="page-card border-l-4 border-l-cyan-500 p-5">
        <h2 class="text-xl font-bold text-slate-900">Portofolio & Rekam Jejak</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola daftar pencapaian dan sertifikasi yang telah Anda peroleh.</p>
    </div>

    {{-- Custom Style for Bootstrap-like form-select but matching SIMPEG UI --}}
    <style>
        .form-select-simpeg {
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03) !important; /* Soft shadow */
            transition: all 0.2s ease-in-out;
        }
        .form-select-simpeg:focus, .form-input-simpeg:focus {
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15) !important; /* Focus ring senada */
            border-color: #06b6d4 !important;
        }
    </style>

    {{-- Search & Filter Bar --}}
    <div class="page-card p-4 sm:p-5">
        <form method="GET" action="{{ route('guru.portofolio.index') }}" class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4">
            
            <!-- 1. Input Search -->
            <div class="w-full sm:flex-1 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <i data-lucide="search" class="h-4 w-4 text-slate-400"></i>
                </div>
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                       placeholder="Cari pencapaian atau sertifikasi..." 
                       class="form-control form-input-simpeg !mt-0 h-[46px] w-full pl-10 pr-4 text-sm rounded-xl border-slate-200">
            </div>

            <!-- 2. Dropdown Filter -->
            <div class="w-full sm:w-64 shrink-0 relative">
                <select name="filter_type" class="form-select form-control form-select-simpeg !mt-0 h-[46px] w-full cursor-pointer appearance-none rounded-xl border-slate-200 pl-4 pr-10 text-sm">
                    <option value="all" {{ ($filterType ?? 'all') == 'all' ? 'selected' : '' }}>Semua Portofolio</option>
                    <option value="pencapaian" {{ ($filterType ?? '') == 'pencapaian' ? 'selected' : '' }}>Daftar Pencapaian</option>
                    <option value="sertifikasi" {{ ($filterType ?? '') == 'sertifikasi' ? 'selected' : '' }}>Daftar Sertifikasi</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                </div>
            </div>

            <!-- 3. Tombol Terapkan -->
            <button type="submit" class="btn-primary !mt-0 h-[46px] w-full sm:w-auto shrink-0 px-8 text-sm rounded-xl flex items-center justify-center transition-all shadow-sm hover:shadow-md">
                <i data-lucide="filter" class="mr-2 h-4 w-4"></i> Terapkan
            </button>

        </form>
    </div>

    {{-- Grid Layout for Pencapaian and Sertifikasi --}}
    <div class="grid gap-6 xl:grid-cols-2">
        
        {{-- SECTION: PENCAPAIAN --}}
        @if (($filterType ?? 'all') === 'all' || ($filterType ?? '') === 'pencapaian')
        <div class="space-y-4">
            <div class="page-card p-5">
                <h3 class="text-lg font-bold tracking-tight text-slate-900 mb-4 flex items-center">
                    <i data-lucide="trophy" class="mr-2 h-5 w-5 text-amber-500"></i> Daftar Pencapaian
                </h3>
                
                @if (isset($achievements) && count($achievements) > 0)
                    <div class="space-y-3">
                        @foreach ($achievements as $achievement)
                            <div class="rounded-xl border border-slate-200/60 bg-slate-50/50 p-4 transition hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-sm font-semibold text-slate-900">{{ $achievement['title'] }}</h4>
                                        <div class="mt-1 flex items-center text-xs text-slate-500">
                                            <i data-lucide="calendar" class="mr-1 h-3 w-3"></i> {{ $achievement['year'] }}
                                        </div>
                                        @if ($achievement['description'])
                                            <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $achievement['description'] }}</p>
                                        @endif
                                        @if (isset($achievement['bukti_file']) && $achievement['bukti_file'])
                                            <div class="mt-3">
                                                <a href="{{ asset('storage/' . $achievement['bukti_file']) }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                                                    <i data-lucide="file-text" class="mr-1.5 h-3.5 w-3.5 text-slate-400"></i> Lihat Bukti
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('guru.portofolio.deletePencapaian') }}" class="shrink-0 form-delete-portofolio">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="achievement_id" value="{{ $achievement['id'] }}">
                                        <button type="button" class="btn-danger text-xs p-2 rounded-lg btn-delete-swal" title="Hapus">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 py-8 text-center">
                        <i data-lucide="award" class="mx-auto h-8 w-8 text-slate-300 mb-2"></i>
                        <p class="text-sm text-slate-500">Belum ada data pencapaian.</p>
                    </div>
                @endif
            </div>

            <div class="page-card p-5">
                <h3 class="text-base font-semibold tracking-tight text-slate-900 mb-4 flex items-center">
                    <i data-lucide="plus-circle" class="mr-2 h-5 w-5 text-cyan-600"></i> Tambah Pencapaian
                </h3>
                <form method="POST" action="{{ route('guru.portofolio.storePencapaian') }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="form-label text-sm">Judul Pencapaian</label>
                        <input type="text" name="judul_pencapaian" required placeholder="Misal: Juara 1 Olimpiade Matematika" class="form-control text-sm">
                    </div>
                    <div>
                        <label class="form-label text-sm">Tahun</label>
                        <input type="number" name="tahun" required min="1900" max="{{ date('Y') }}" placeholder="2026" class="form-control text-sm">
                    </div>
                    <div>
                        <label class="form-label text-sm">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="3" maxlength="500" placeholder="Penjelasan singkat tentang pencapaian..." class="form-control text-sm"></textarea>
                    </div>
                    <div>
                        <label class="form-label text-sm">Bukti Fisik</label>
                        <input type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" class="form-control text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                        <div class="form-text text-danger text-red-500 mt-1" style="font-size: 0.75rem;">
                            * Format yang diizinkan: Foto/PDF (Maksimal 2MB)
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="btn-primary w-full text-sm justify-center">
                            <i data-lucide="save" class="mr-2 h-4 w-4"></i> Simpan Pencapaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- SECTION: SERTIFIKASI --}}
        @if (($filterType ?? 'all') === 'all' || ($filterType ?? '') === 'sertifikasi')
        <div class="space-y-4">
            <div class="page-card p-5">
                <h3 class="text-lg font-bold tracking-tight text-slate-900 mb-4 flex items-center">
                    <i data-lucide="shield-check" class="mr-2 h-5 w-5 text-emerald-500"></i> Daftar Sertifikasi
                </h3>
                
                @if (isset($certifications) && count($certifications) > 0)
                    <div class="space-y-3">
                        @foreach ($certifications as $cert)
                            <div class="rounded-xl border border-slate-200/60 bg-slate-50/50 p-4 transition hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-sm font-semibold text-slate-900">{{ $cert['name'] }}</h4>
                                        <div class="mt-1 flex flex-wrap gap-y-1 gap-x-4 text-xs text-slate-500">
                                            <span class="flex items-center"><i data-lucide="building" class="mr-1 h-3 w-3"></i> {{ $cert['issuer'] }}</span>
                                            <span class="flex items-center"><i data-lucide="calendar-check" class="mr-1 h-3 w-3"></i> {{ \Carbon\Carbon::parse($cert['issued_date'])->format('d M Y') }}</span>
                                            @if ($cert['expires_date'])
                                                <span class="flex items-center text-rose-500"><i data-lucide="calendar-off" class="mr-1 h-3 w-3"></i> s/d {{ \Carbon\Carbon::parse($cert['expires_date'])->format('d M Y') }}</span>
                                            @endif
                                        </div>
                                        @if (isset($cert['credential_url']) && $cert['credential_url'])
                                            <div class="mt-3 inline-block mr-2">
                                                <a href="{{ $cert['credential_url'] }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                                                    <i data-lucide="external-link" class="mr-1.5 h-3.5 w-3.5 text-slate-400"></i> Lihat Kredensial
                                                </a>
                                            </div>
                                        @endif
                                        @if (isset($cert['bukti_file']) && $cert['bukti_file'])
                                            <div class="mt-3 inline-block">
                                                <a href="{{ asset('storage/' . $cert['bukti_file']) }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                                                    <i data-lucide="file-text" class="mr-1.5 h-3.5 w-3.5 text-slate-400"></i> Lihat Bukti
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('guru.portofolio.deleteSertifikasi') }}" class="shrink-0 form-delete-portofolio">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="certification_id" value="{{ $cert['id'] }}">
                                        <button type="button" class="btn-danger text-xs p-2 rounded-lg btn-delete-swal" title="Hapus">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 py-8 text-center">
                        <i data-lucide="file-badge-2" class="mx-auto h-8 w-8 text-slate-300 mb-2"></i>
                        <p class="text-sm text-slate-500">Belum ada data sertifikasi.</p>
                    </div>
                @endif
            </div>

            <div class="page-card p-5">
                <h3 class="text-base font-semibold tracking-tight text-slate-900 mb-4 flex items-center">
                    <i data-lucide="plus-circle" class="mr-2 h-5 w-5 text-cyan-600"></i> Tambah Sertifikasi
                </h3>
                <form method="POST" action="{{ route('guru.portofolio.storeSertifikasi') }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="form-label text-sm">Nama Sertifikasi</label>
                        <input type="text" name="nama_sertifikasi" required placeholder="Misal: Google Cloud Certified Associate" class="form-control text-sm">
                    </div>
                    <div>
                        <label class="form-label text-sm">Penerbit</label>
                        <input type="text" name="penerbit" required placeholder="Misal: Google" class="form-control text-sm">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label text-sm">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" required class="form-control text-sm">
                        </div>
                        <div>
                            <label class="form-label text-sm">Tanggal Kadaluarsa (opsional)</label>
                            <input type="date" name="tanggal_kadaluarsa" class="form-control text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-sm">URL Kredensial (opsional)</label>
                        <input type="url" name="url_kredensial" placeholder="https://www.credly.com/..." class="form-control text-sm">
                    </div>
                    <div>
                        <label class="form-label text-sm">Bukti Fisik</label>
                        <input type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" class="form-control text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                        <div class="form-text text-danger text-red-500 mt-1" style="font-size: 0.75rem;">
                            * Format yang diizinkan: Foto/PDF (Maksimal 2MB)
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="btn-primary w-full text-sm justify-center">
                            <i data-lucide="save" class="mr-2 h-4 w-4"></i> Simpan Sertifikasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete-swal');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const form = this.closest('.form-delete-portofolio');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data ini akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl text-sm px-5 py-2 font-semibold',
                        cancelButton: 'rounded-xl text-sm px-5 py-2 font-semibold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
