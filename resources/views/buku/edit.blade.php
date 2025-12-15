<x-layout>
    <div class="container mt-4">
        <h1 class="mb-4">Edit Buku</h1>

        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" 
                       class="form-control" 
                       name="judul" 
                       id="judul" 
                       value="{{ old('judul', $buku->judul) }}" 
                       required>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <select name="category_id" id="category" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ $category->id == old('category_id', $buku->category_id) ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="sampul" class="form-label">Sampul Buku</label><br>
                @if ($buku->sampul)
                    <img src="{{ asset('storage/' . $buku->sampul) }}" class="img-preview img-fluid mb-3" width="120">
                @else
                    <img class="img-preview img-fluid mb-3" style="display:none;" width="120">
                @endif
                <input type="file" class="form-control" name="sampul" id="sampul" onchange="previewImage()">
            </div>

            <div class="mb-3">
                <label for="penulis" class="form-label">Penulis</label>
                <select name="penulis_id" id="penulis" class="form-control" required>
                    @foreach ($penulises as $penulis)
                        <option value="{{ $penulis->id }}" 
                            {{ $penulis->id == old('penulis_id', $buku->penulis_id) ? 'selected' : '' }}>
                            {{ $penulis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="penerbit" class="form-label">Penerbit</label>
                <select name="penerbit_id" id="penerbit" class="form-control" required>
                    @foreach ($penerbits as $penerbit)
                        <option value="{{ $penerbit->id }}" 
                            {{ $penerbit->id == old('penerbit_id', $buku->penerbit_id) ? 'selected' : '' }}>
                            {{ $penerbit->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Perbarui</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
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
