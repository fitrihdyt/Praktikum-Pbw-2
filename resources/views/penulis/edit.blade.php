<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Edit Penulis</h1>

        <form action="{{ route('penulis.update', $penulis->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Penulis</label>
                <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" id="nama" value="{{ old('nama', $penulis->nama) }}" required>
            </div>

            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
            <button type="submit" class="btn btn-success">Perbarui</button>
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
