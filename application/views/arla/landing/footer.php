<footer style="background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%); color: #fff; padding: 50px 20px; position: relative;">
    <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px;">

        <!-- Logo dan deskripsi -->
        <div style="flex: 1 1 300px;">
            <img src="<?= base_url('assets/logo.png') ?>" alt="Arla Logo" width="200" />
            <p style="margin-top: 15px; font-size: 15px; line-height: 1.6;">
                Arla Jaya Toner merupakan distributor cartridge, toner dan tinta berpengalaman dengan akses toko offline dan online dengan jangkauan seluruh wilayah Indonesia. Kami melayani jual beli tinta, toner, dan cartridge baru dan bekas. Selain itu, kami juga menerima cartridge, toner dan tinta baru dan bekas dengan jumlah/partai besar dengan layanan pick up terbaik ke lokasi.
            </p>
        </div>

        <!-- Kontak -->
        <div style="flex: 1 1 250px;">
            <h4 style="margin-bottom: 15px;font-size: 15px; color: #ffffffff;">Kontak Kami</h4>
            <p style="font-size: 15px;"><i class="fa fa-map-marker-alt"></i> Komplek Karang Tengah Permai Blok Salam No.7</p>
            <p style="font-size: 15px;"><i class="fa fa-phone"></i> 0812 9844 4406, 0819 1554 8066</p>
            <p style="font-size: 15px;"><i class="fa fa-envelope"></i> info@arlajayatoner.com</p>
        </div>

        <!-- Maps -->
        <div style="flex: 1 1 350px;">
            <h4 style="margin-bottom: 15px; font-size: 15px;color: #ffffffff;">Lokasi Kami</h4>
            <div style="border: 2px solid #444; border-radius: 10px; overflow: hidden;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2530.9273019738316!2d106.71364781512058!3d-6.219802619177214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f999b8ae958b%3A0x279d376e7191b707!2sArla%20jaya%20com!5e1!3m2!1sid!2sid!4v1753005340053!5m2!1sid!2sid" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
    <!-- Modal Detail Produk -->
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="productDetailModalLabel">Detail Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 text-center mb-3 mb-md-0">
                            <img id="modalImage" src="" class="img-fluid rounded-3 shadow-sm mb-3" alt="Gambar Produk">
                            <div class="d-flex justify-content-center gap-2 flex-wrap" id="modalThumbnails"></div>
                        </div>
                        <div class="col-md-7">
                            <h4 id="modalTitle" style="color: #000;"></h4>
                            <p id="modalBrand" style="color: #000;" class="text-muted mb-1"></p>
                            <h5 id="modalPrice" style="color: #000;" class="text-success"></h5>
                            <p id="modalDescription" style="color: #000;">Deskripsi lengkap produk akan ditampilkan di sini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="waModal" tabindex="-1" aria-labelledby="waModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title" id="waModalLabel">
                        <i class="fab fa-whatsapp me-2"></i> Chat dengan Admin
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="waForm">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="waName" class="form-label">Nama Anda</label>
                            <input type="text" class="form-control" id="waName" placeholder="Masukkan ex: Echa" required>
                        </div>
                        <div class="mb-3">
                            <label for="waName" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="waName" placeholder="ex: 08978201075" required>
                        </div>
                        <div class="mb-3">
                            <label for="waMessage" class="form-label">Pesan</label>
                            <textarea class="form-control" id="waMessage" rows="3" placeholder="Tulis Pesan Anda..." required></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success rounded-pill px-4">
                                <i class="fab fa-whatsapp me-2"></i> Kirim ke WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="official-store-container text-center my-5">
        <div class="official-store-list d-flex justify-content-center gap-4 flex-wrap">
            <div class="store-item text-center">
                <a href="https://www.tokopedia.com/arlajayashop">
                    <img src="<?= base_url('assets/iconku/tokopedia.png') ?>" alt="Tokopedia" class="store-logo">
                </a>
                <p class="mt-2">Tokopedia</p>
            </div>
            <div class="store-item text-center">
                <a href="https://www.shopee.com/arlajayashop">
                    <img src="<?= base_url('assets/iconku/shopee.jpg') ?>" alt="Shopee" class="store-logo">
                </a>
                <p class="mt-2">Shopee</p>
            </div>
            <div class="store-item text-center">
                <img src="<?= base_url('assets/iconku/lazada.png') ?>" alt="Lazada" class="store-logo">
                <p class="mt-2">Lazada</p>
            </div>
            <div class="store-item text-center">
                <img src="<?= base_url('assets/logo.png') ?>" alt="Lazada" class="stor0-logo">
                <p class="mt-2">Arla Jaya Toner</p>
            </div>
        </div>
    </div>
    <!-- Copyright -->
    <div style="text-align: center; margin-top: 30px; border-top: 1px solid #333; padding-top: 20px; font-size: 14px;">
        &copy; <?= date('Y') ?> Arla Jaya Toner. All Rights Reserved.
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SwiperJS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- Three.js CDN -->
<!-- VANTA + Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/three@0.152.2/build/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@0.5.24/dist/vanta.net.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi feather icon
        feather.replace();

        // Inisialisasi swiper
        const swiper = new Swiper(".layananKamiSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 1000, // 3000 ms = 3 detik antar slide
                disableOnInteraction: false // tetap auto meskipun user geser manual
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                576: {
                    slidesPerView: 1.2
                },
                768: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
            }
        });

        // Fade-in animation when element appears
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target); // opsional: agar hanya trigger 1x
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    });
</script>
<!-- Script animasi -->
<script>
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({
        canvas: document.getElementById("vanta-bg"),
        alpha: true
    });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);

    const geometry = new THREE.TorusKnotGeometry(10, 3, 100, 16);
    const material = new THREE.MeshStandardMaterial({
        color: 0xff0000,
        metalness: 0.6,
        roughness: 0.2
    });
    const torusKnot = new THREE.Mesh(geometry, material);
    scene.add(torusKnot);

    const pointLight = new THREE.PointLight(0xffffff, 1);
    pointLight.position.set(25, 25, 25);
    scene.add(pointLight);

    camera.position.z = 35;

    function animate() {
        requestAnimationFrame(animate);
        torusKnot.rotation.x += 0.01;
        torusKnot.rotation.y += 0.01;
        renderer.render(scene, camera);
    }

    animate();

    // Responsif
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
</script>
<script>
    document.getElementById('waForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var name = document.getElementById('waName').value.trim();
        var message = document.getElementById('waMessage').value.trim();

        if (name && message) {
            var encodedMessage = encodeURIComponent("Halo Admin, saya " + name + ".\n" + message);
            var phoneNumber = "6281234567890"; // Ganti sesuai nomor admin
            var waLink = "https://wa.me/" + phoneNumber + "?text=" + encodedMessage;
            window.open(waLink, '_blank');
        }
    });
</script>

<script>
    function showProductDetail(el) {
        const image = el.getAttribute('data-image');
        const title = el.getAttribute('data-title');
        const brand = el.getAttribute('data-brand');
        const price = el.getAttribute('data-price');
        const description = el.getAttribute('data-description');
        const thumbnails = JSON.parse(el.getAttribute('data-thumbnails') || '[]');

        document.getElementById('modalImage').src = image;
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalBrand').textContent = brand;
        document.getElementById('modalPrice').textContent = price;
        document.getElementById('modalDescription').textContent = description;

        const thumbnailContainer = document.getElementById('modalThumbnails');
        thumbnailContainer.innerHTML = '';

        thumbnails.forEach(src => {
            const img = document.createElement('img');
            img.src = src;
            img.className = 'img-thumbnail me-1';
            img.style.width = '60px';
            img.style.cursor = 'pointer';
            img.onclick = () => {
                document.getElementById('modalImage').src = src;
            };
            thumbnailContainer.appendChild(img);
        });

        // Tampilkan modal
        const modal = new bootstrap.Modal(document.getElementById('productDetailModal'));
        modal.show();
    }
</script>

</body>

</html>