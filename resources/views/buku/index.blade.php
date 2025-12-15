<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Daftar Buku</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>
        <a href="{{ route('book.export') }}" class="btn btn-success mb-3">Export</a>
        <form action="{{ route('book.import') }}" method="POST" enctype="multipart/form-data" class="mb-3">
            @csrf
            <input type="file" name="file" required>
            <button type="submit" class="btn btn-primary">Import</button>
        </form>


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Sampul</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $buku->judul }}</td>
                        <td>{{ $buku->category->nama ?? '-' }}</td>
                        <td>{{ $buku->penulis->nama ?? '-' }}</td>
                        <td>{{ $buku->penerbit->nama ?? '-' }}</td>
                        <td>
                            @if ($buku->sampul)
                                <img src="{{ asset('storage/' . $buku->sampul) }}" width="70">
                            @else
                                <small>Tidak ada</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline;">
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
