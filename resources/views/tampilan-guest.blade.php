<x-guest-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
            </div>

            <h2 class="text-center mb-4">Selamat Datang di Website Manajemen Buku</h2>
            <h2 class="text-center mb-4">Silahkan Login terlebih dahulu</h2>

            <div class="d-flex justify-content-center mt-4">
                <a href="{{ route('login') }}" class="btn btn-primary me-2" role="button" aria-label="Login">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary" role="button" aria-label="Register">Register</a>
            </div>
        </div>
    </div>
</x-guest-layout>
