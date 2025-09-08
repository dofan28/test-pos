<h2>Hasil Transaksi</h2>

<p>Produk: <?= esc($product['name']) ?></p>
<p>Harga: Rp <?= number_format($product['price'],0,',','.') ?>/<?= esc($product['unit']) ?></p>

<?php if ($product['type_formula'] === 'unit'): ?>
    <p>Qty: <?= esc($input['qty']) ?></p>
<?php else: ?>
    <p>Panjang: <?= esc($input['panjang']) ?> | Lebar: <?= esc($input['lebar']) ?></p>
<?php endif; ?>

<h3>Total: Rp <?= number_format($total,0,',','.') ?></h3>
<a href="/transaction">Kembali</a>

