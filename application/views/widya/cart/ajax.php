<script>
    function addToCart(id_produk) {
        $.get('<?= site_url('widya/add/') ?>' + id_produk, function(res) {
            // Setelah berhasil add to cart, panggil rekomendasi
            $.get('<?= site_url('widya/get_rekom_ajax/') ?>' + id_produk, function(data) {
                const rekom = JSON.parse(data);
                let html = '<h5 class="mt-4">Orang juga membeli:</h5><ul>';
                rekom.forEach(item => {
                    html += `
                        <li>
                            <b>${item.nama_produk}</b> - Rp ${parseInt(item.harga).toLocaleString('id-ID')}
                            <a href="javascript:void(0)" onclick="addToCart(${item.id_produk})" class="btn btn-sm btn-outline-primary ms-2">+ Keranjang</a>
                        </li>`;
                });
                html += '</ul>';
                $('#rekomendasi-area').html(html); // tampilkan hasil rekomendasi
                $('#update_keranjang').html('<a href="<?= base_url('widya/cart') ?>"class="btn btn-sm btn-outline-primary ms-2">Update Keranjang</a>'); // tampilkan hasil rekomendasi
            });
        });
    }
</script>