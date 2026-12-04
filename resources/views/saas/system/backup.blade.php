@extends('layouts.app')

@section('title', 'Backup Database')

@section('content')
    <x-page-header title="Backup Database" :breadcrumb="['System' => null, 'Backup Database' => route('saas.system.backup')]" />
    <x-alert />

    <x-card title="Cadangan database">
        <p class="text-muted">File disimpan di server dan hanya dapat diakses Super Admin. Unduhan berupa file ZIP. Backup tidak menyertakan file unggahan di luar database.</p>

        @if ($canManage)
            <form method="POST" action="{{ route('saas.system.backup.store') }}" class="mb-3" onsubmit="return confirm('Buat backup database sekarang?')">
                @csrf
                <x-button type="submit" icon="bx bx-data">Buat backup</x-button>
            </form>
        @endif

        <x-table>
            <thead>
                <tr>
                    <th>File</th>
                    <th>Ukuran</th>
                    <th>Waktu</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($files as $file)
                    <tr>
                        <td>{{ $file['name'] }}</td>
                        <td>{{ number_format($file['size'] / 1024, 0, ',', '.') }} KB</td>
                        <td>{{ \Illuminate\Support\Carbon::createFromTimestamp($file['modified_at'])->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                        <td class="text-end text-nowrap">
                            <x-button href="{{ route('saas.system.backup.download', ['file' => $file['name']]) }}" variant="light" icon="bx bx-download">Unduh ZIP</x-button>
                            @if ($canManage)
                                <form method="POST" action="{{ route('saas.system.backup.destroy', ['file' => $file['name']]) }}" class="d-inline" onsubmit="return confirm('Hapus file backup ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" icon="bx bx-trash">Hapus</x-button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted text-center">Belum ada file backup.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </x-card>
@endsection
