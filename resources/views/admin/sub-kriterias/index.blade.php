@extends('layouts.app')

@section('title', 'Data Kompetensi')

@section('content')
    <div class="page-stack">
        <div class="page-card">
            <div class="page-card-header">
                <div>
                    <h3 class="page-card-title">Data Kompetensi / Sub Kriteria</h3>
                    <p class="page-card-subtitle">Kompetensi turunan dari setiap kriteria penilaian.</p>
                </div>

                <button type="button" class="btn-primary" onclick="openModal('createSubModal')">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Kompetensi
                </button>
            </div>

            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Kode</th>
                            <th>Nama Kompetensi</th>
                            <th>Bobot</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subKriterias as $sub)
                            <tr>
                                <td>{{ $sub->kriteria->name }}</td>
                                <td><span class="badge badge-info">{{ $sub->kode }}</span></td>
                                <td class="font-semibold text-slate-900">{{ $sub->name }}</td>
                                <td>{{ $sub->bobot }}%</td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button
                                            type="button"
                                            class="btn-secondary"
                                            onclick="openEditSubModal('{{ $sub->id }}', '{{ $sub->kriteria_id }}', @js($sub->kode), @js($sub->name), '{{ $sub->bobot }}')"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            class="btn-danger animate-fade-in"
                                            onclick="confirmDelete('{{ route('admin.sub-kriterias.destroy', $sub->id) }}', 'Hapus Kompetensi?', 'Apakah Anda yakin ingin menghapus kompetensi {{ $sub->name }}?')"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i data-lucide="layers-3" class="h-10 w-10 mb-2 stroke-[1.5]"></i>
                                        <p class="text-sm font-medium">Belum ada kompetensi.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4">
                {{ $subKriterias->links() }}
            </div>
        </div>

        <!-- Create Kompetensi Modal -->
        <div id="createSubModal" class="glass-modal-backdrop hidden">
            <div class="w-full max-w-lg glass-modal-panel">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h3 class="page-card-title">Tambah Kompetensi</h3>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" onclick="closeModal('createSubModal')">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.sub-kriterias.store') }}" class="space-y-4 p-5">
                    @csrf
                    @include('admin.sub-kriterias._form-fields', ['prefix' => 'create', 'subKriteria' => null])
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" onclick="closeModal('createSubModal')">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Kompetensi Modal -->
        <div id="editSubModal" class="glass-modal-backdrop hidden">
            <div class="w-full max-w-lg glass-modal-panel">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h3 class="page-card-title">Edit Kompetensi</h3>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" onclick="closeModal('editSubModal')">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" id="editSubForm" class="space-y-4 p-5">
                    @csrf
                    @method('PUT')
                    @include('admin.sub-kriterias._form-fields', ['prefix' => 'edit', 'subKriteria' => null])
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" onclick="closeModal('editSubModal')">Batal</button>
                        <button type="submit" class="btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
            document.body.classList.add('overflow-y-hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
            document.body.classList.remove('overflow-y-hidden');
        }

        function openEditSubModal(id, kriteriaId, kode, name, bobot) {
            document.getElementById('editSubForm').action = `/admin/sub-kriterias/${id}`;
            document.getElementById('edit_kriteria_id').value = kriteriaId;
            document.getElementById('edit_kode').value = kode;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_bobot').value = bobot;
            openModal('editSubModal');
        }
    </script>
@endsection
