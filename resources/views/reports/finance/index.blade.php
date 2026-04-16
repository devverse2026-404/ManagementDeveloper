@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan Proyek')

@section('content')
<div class="card">
    <div class="card-header">📊 Pilih Proyek</div>
    
    @if($projects->isEmpty())
        <div style="padding: 40px; text-align: center; color: var(--text-gray);">
            <p>Belum ada proyek. <a href="{{ route('projects.create') }}">Buat proyek baru</a></p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Proyek</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td><strong>{{ $project->name }}</strong></td>
                        <td>{{ $project->location }}</td>
                        <td>
                            <span style="
                                padding: 3px 8px;
                                border-radius: 4px;
                                font-size: 11px;
                                background-color: {{ $project->status === 'completed' ? '#d4edda' : ($project->status === 'on_progress' ? '#fff3cd' : '#e7d4f5') }};
                                color: {{ $project->status === 'completed' ? '#155724' : ($project->status === 'on_progress' ? '#856404' : '#721c24') }};
                            ">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('reports.finance.summary', $project) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px; margin-right: 5px;">
                                <i class="fas fa-file-alt"></i> Laporan
                            </a>
                            <a href="{{ route('reports.finance.cash-in', $project) }}" class="btn btn-success" style="padding: 5px 10px; font-size: 12px; margin-right: 5px;">
                                <i class="fas fa-arrow-up"></i> Cash In
                            </a>
                            <a href="{{ route('reports.finance.cash-out', $project) }}" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">
                                <i class="fas fa-arrow-down"></i> Cash Out
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
