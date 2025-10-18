<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="fas fa-newspaper"></i> Portal Berita</h5>
                <p class="text-muted">Menyajikan berita terkini dan terpercaya untuk Anda.</p>
            </div>
            <div class="col-md-4">
                <h5>Kategori</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('categories.show', 'politik') }}" class="text-light">Politik</a></li>
                    <li><a href="{{ route('categories.show', 'ekonomi') }}" class="text-light">Ekonomi</a></li>
                    <li><a href="{{ route('categories.show', 'teknologi') }}" class="text-light">Teknologi</a></li>
                    <li><a href="{{ route('categories.show', 'olahraga') }}" class="text-light">Olahraga</a></li>
                    <li><a href="{{ route('categories.show', 'budaya') }}" class="text-light">Budaya</a></li>
                    <li><a href="{{ route('categories.show', 'kesehatan') }}" class="text-light">Kesehatan</a></li>
                    <li><a href="{{ route('categories.show', 'hiburan') }}" class="text-light">Hiburan</a></li>
                    <li><a href="{{ route('categories.show', 'pendidikan') }}" class="text-light">Pendidikan</a></li>
                    <li><a href="{{ route('categories.show', 'lingkungan') }}" class="text-light">Lingkungan</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Ikuti Kami</h5>
                <div class="social-links">
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-2x"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-2x"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-2x"></i></a>
                </div>
            </div>
        </div>
        <hr class="bg-light">
        <div class="text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Portal Berita. All rights reserved.</p>
        </div>
    </div>
</footer>