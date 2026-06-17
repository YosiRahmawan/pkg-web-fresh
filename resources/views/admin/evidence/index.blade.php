@extends('layouts.app')

@section('title', 'Validasi Evidence')

@section('content')
    <div class="page-stack">
        <div class="page-card">
            <div class="page-card-header">
                <div>
                    <h3 class="page-card-title">Validasi Evidence</h3>
                    <p class="page-card-subtitle">Tinjau dan validasi evidence yang dikirim guru.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($evidences as $e)
                            <tr>
                                <td class="font-semibold text-slate-900">{{ $e->guru->user->name }}</td>
                                <td>{{ $e->subject }}</td>
                                <td>{{ $e->kelas }}</td>
                                <td>{{ $e->tanggal }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $e->file) }}" target="_blank" class="link-action">
                                        <i data-lucide="external-link" class="h-4 w-4 inline-block mr-1"></i> Lihat File
                                    </a>
                                </td>
                                <td>
                                    <span class="badge {{ $e->status == 'approved' ? 'badge-success' : ($e->status == 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ strtoupper($e->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($e->status == 'pending')
                                        <div class="flex flex-wrap items-center gap-2">
                                            <form action="{{ route('admin.evidences.approve', $e->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-primary py-1 px-3 text-xs">Approve</button>
                                            </form>

                                            <form action="{{ route('admin.evidences.reject', $e->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-danger py-1 px-3 text-xs">Reject</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <i data-lucide="folder-open" class="h-10 w-10 mb-2 stroke-[1.5]"></i>
                                        <p class="text-sm font-medium">Belum ada evidence.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
