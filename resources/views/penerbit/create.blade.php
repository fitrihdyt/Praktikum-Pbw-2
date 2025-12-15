<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Tambah Penerbit</h1>

        <form action="{{ route('penerbit.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ old('nama') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    <script>
        function previewImage() {
            const image = document.querySelector('#sampul');
            const preview = document.querySelector('.img-preview');

            preview.style.display = 'block';
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(e) {
                preview.src = e.target.result;
            }
        }
    </script>
</x-layout>
