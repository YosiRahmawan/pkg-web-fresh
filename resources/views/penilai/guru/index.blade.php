@extends('layouts.app')

@section('title', 'Guru Yang Harus Dinilai')

@section('content')
    <div class="page-card dark:bg-slate-900 dark:border-slate-800">
        <div class="page-card-header border-b border-slate-200/80 dark:border-slate-800/80">
            <div>
                <h3 class="page-card-title dark:text-slate-100">Guru Yang Harus Dinilai</h3>
                <p class="page-card-subtitle dark:text-slate-400">Daftar assignment penilaian yang menjadi tanggung jawab Anda.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th class="dark:text-slate-300">Nama Guru</th>
                        <th class="dark:text-slate-300">Mata Pelajaran</th>
                        <th class="dark:text-slate-300">Status</th>
                        <th class="dark:text-slate-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="dark:divide-slate-800/80">
                    @forelse ($assignments as $assignment)
                        <tr class="dark:hover:bg-slate-800/50">
                            <td class="font-semibold text-slate-900 dark:text-slate-100">{{ $assignment->guru->user->name }}</td>
                            <td class="dark:text-slate-400">{{ $assignment->guru->subject }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'belum_mulai' => 'badge-danger',
                                        'draft' => 'badge-warning',
                                        'submitted' => 'badge-info',
                                        'reviewed' => 'badge-success',
                                        'revised' => 'badge-danger',
                                        'finalized' => 'badge-success',
                                    ];
                                @endphp
                                <span class="badge {{ $statusClasses[$assignment->evaluation_status] ?? 'badge-info' }}">
                                    {{ str_replace('_', ' ', strtoupper($assignment->evaluation_status)) }}
                                </span>
                            </td>
                            <td class="flex items-center gap-2">
                                @if ($assignment->evaluation_status == 'belum_mulai')
                                    <a href="{{ route('penilai.penilaian.create', $assignment->guru->id) }}" class="btn-primary">Mulai Penilaian</a>
                                @elseif($assignment->evaluation_status == 'draft')
                                    <a href="{{ route('penilai.penilaian.edit', $assignment->evaluation_id) }}" class="btn-secondary">Lanjutkan Draft</a>
                                @elseif($assignment->evaluation_status == 'revised')
                                    <a href="{{ route('penilai.penilaian.edit', $assignment->evaluation_id) }}" class="btn-secondary">Revisi Penilaian</a>
                                @else
                                    <a href="{{ route('penilai.hasil.detail', $assignment->evaluation_id) }}" class="btn-secondary">Lihat Hasil</a>
                                @endif
                                
                                <!-- Tombol Lihat Porto -->
                                <button onclick="openModalPorto('{{ $assignment->guru->id }}')" class="btn-secondary flex items-center gap-2 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                    <i data-lucide="folder-open" class="h-4 w-4"></i> Porto
                                </button>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-slate-500">Belum ada guru yang ditugaskan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- === KUMPULAN MODAL PORTOFOLIO === -->
    @foreach ($assignments as $assignment)
        <div id="modal-porto-{{ $assignment->guru->id }}" class="fixed inset-0 z-[100] flex hidden items-center justify-center p-4">
            
            <!-- Background Overlay -->
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" onclick="closeModalPorto('{{ $assignment->guru->id }}')"></div>
            
            <!-- Modal Content -->
            <div class="relative z-10 max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white shadow-2xl dark:bg-slate-900 dark:border dark:border-slate-800">
                <!-- Modal Header -->
                <div class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/95 px-6 py-4 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">Portofolio: {{ $assignment->guru->user->name }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Pencapaian dan Sertifikasi</p>
                    </div>
                    <button onclick="closeModalPorto('{{ $assignment->guru->id }}')" class="rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-300">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <div class="grid gap-6 md:grid-cols-2">
                        {{-- Pencapaian --}}
                        <div>
                            <h4 class="mb-3 flex items-center text-sm font-bold text-slate-900 dark:text-slate-100">
                                <i data-lucide="trophy" class="mr-2 h-4 w-4 text-amber-500"></i> Pencapaian
                            </h4>
                            @if (isset($assignment->guru->achievements) && is_array($assignment->guru->achievements) && count($assignment->guru->achievements) > 0)
                                <div class="space-y-3">
                                    @foreach ($assignment->guru->achievements as $achievement)
                                        <div class="rounded-xl border border-slate-200/60 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-900/50">
                                            <h5 class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $achievement['title'] }}</h5>
                                            <div class="mt-1 flex items-center text-xs text-slate-500 dark:text-slate-400">
                                                <i data-lucide="calendar" class="mr-1 h-3 w-3"></i> {{ $achievement['year'] }}
                                            </div>
                                            @if (!empty($achievement['description']))
                                                <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $achievement['description'] }}</p>
                                            @endif
                                            @if (!empty($achievement['bukti_file']))
                                                <div class="mt-3">
                                                    <a href="{{ asset('storage/' . $achievement['bukti_file']) }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700 dark:hover:bg-slate-700">
                                                        <i data-lucide="file-text" class="mr-1.5 h-3.5 w-3.5 text-slate-400 dark:text-slate-500"></i> Lihat Bukti
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-dashed border-slate-300 py-6 text-center dark:border-slate-700">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada data pencapaian.</p>
                                </div>
                            @endif
                        </div>

                        {{-- Sertifikasi --}}
                        <div>
                            <h4 class="mb-3 flex items-center text-sm font-bold text-slate-900 dark:text-slate-100">
                                <i data-lucide="shield-check" class="mr-2 h-4 w-4 text-emerald-500"></i> Sertifikasi
                            </h4>
                            @if (isset($assignment->guru->certifications) && is_array($assignment->guru->certifications) && count($assignment->guru->certifications) > 0)
                                <div class="space-y-3">
                                    @foreach ($assignment->guru->certifications as $cert)
                                        <div class="rounded-xl border border-slate-200/60 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-900/50">
                                            <h5 class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $cert['name'] }}</h5>
                                            <div class="mt-1 flex flex-wrap gap-y-1 gap-x-4 text-xs text-slate-500 dark:text-slate-400">
                                                <span class="flex items-center"><i data-lucide="building" class="mr-1 h-3 w-3"></i> {{ $cert['issuer'] }}</span>
                                                <span class="flex items-center"><i data-lucide="calendar-check" class="mr-1 h-3 w-3"></i> {{ \Carbon\Carbon::parse($cert['issued_date'])->format('Y') }}</span>
                                            </div>
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                @if (!empty($cert['credential_url']))
                                                    <a href="{{ $cert['credential_url'] }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700 dark:hover:bg-slate-700">
                                                        <i data-lucide="external-link" class="mr-1.5 h-3.5 w-3.5 text-slate-400 dark:text-slate-500"></i> Kredensial
                                                    </a>
                                                @endif
                                                @if (!empty($cert['bukti_file']))
                                                    <a href="{{ asset('storage/' . $cert['bukti_file']) }}" target="_blank" class="inline-flex items-center rounded-lg bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700 dark:hover:bg-slate-700">
                                                        <i data-lucide="file-text" class="mr-1.5 h-3.5 w-3.5 text-slate-400 dark:text-slate-500"></i> Lihat Bukti
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-dashed border-slate-300 py-6 text-center dark:border-slate-700">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada data sertifikasi.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    function openModalPorto(guruId) {
        const modal = document.getElementById('modal-porto-' + guruId);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            // Refresh lucide icons in case they weren't rendered inside the hidden modal
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    }

    function closeModalPorto(guruId) {
        const modal = document.getElementById('modal-porto-' + guruId);
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target.id && e.target.id.startsWith('modal-porto-')) {
            e.target.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });
</script>
@endpush
