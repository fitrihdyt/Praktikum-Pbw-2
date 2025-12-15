<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Daftar Penerbit</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('penerbit.create') }}" class="btn btn-primary mb-3">Tambah Penerbit</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penerbits as $penerbit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penerbit->nama }}</td>
                        <td>
                            <a href="{{ route('penerbit.edit', $penerbit->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('penerbit.destroy', $penerbit->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin mau hapus?')" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
