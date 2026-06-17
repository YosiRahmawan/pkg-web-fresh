@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('content')
    <div class="page-stack">
        <div class="page-card">
            <div class="page-card-header">
                <div>
                    <h3 class="page-card-title">Data Jabatan</h3>
                    <p class="page-card-subtitle">Kelola jabatan guru yang digunakan pada data master.</p>
                </div>

                <button type="button" class="btn-primary" onclick="openModal('createJabatanModal')">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Jabatan
                </button>
            </div>

            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Nama Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jabatans as $jabatan)
                            <tr>
                                <td class="font-semibold text-slate-900">{{ $jabatan->name }}</td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button" class="btn-secondary" onclick="openEditJabatanModal('{{ $jabatan->id }}', @js($jabatan->name))">Edit</button>
                                        <button
                                            type="button"
                                            class="btn-danger animate-fade-in"
                                            onclick="confirmDelete('{{ route('admin.jabatans.destroy', $jabatan->id) }}', 'Hapus Jabatan?', 'Apakah Anda yakin ingin menghapus jabatan {{ $jabatan->name }}?')"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-12">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i data-lucide="briefcase-business" class="h-10 w-10 mb-2 stroke-[1.5]"></i>
                                        <p class="text-sm font-medium">Belum ada jabatan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4">
                {{ $jabatans->links() }}
            </div>
        </div>

        <!-- Create Jabatan Modal -->
        <div id="createJabatanModal" class="glass-modal-backdrop hidden">
            <div class="w-full max-w-lg glass-modal-panel">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h3 class="page-card-title">Tambah Jabatan</h3>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" onclick="closeModal('createJabatanModal')">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.jabatans.store') }}" class="space-y-4 p-5">
                    @csrf
                    <div>
                        <label class="form-label">Nama Jabatan</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" onclick="closeModal('createJabatanModal')">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Jabatan Modal -->
        <div id="editJabatanModal" class="glass-modal-backdrop hidden">
            <div class="w-full max-w-lg glass-modal-panel">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h3 class="page-card-title">Edit Jabatan</h3>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" onclick="closeModal('editJabatanModal')">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" id="editJabatanForm" class="space-y-4 p-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="form-label">Nama Jabatan</label>
                        <input type="text" name="name" id="edit_jabatan_name" class="form-control" required>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" onclick="closeModal('editJabatanModal')">Batal</button>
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

        function openEditJabatanModal(id, name) {
            document.getElementById('editJabatanForm').action = `/admin/jabatans/${id}`;
            document.getElementById('edit_jabatan_name').value = name;
            openModal('editJabatanModal');
        }
    </script>
@endsection
