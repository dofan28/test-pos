<!DOCTYPE html>
<html>

<head>
    <title>Daftar Produk</title>
</head>

<body>
    <h2>Daftar Produk</h2>
    <a href="/product/create">Tambahkan Produk</a> | <a href="/transaction">Mulai Transaksi</a>

    <!-- Form Search -->
    <form method="get" action="/product">
        <input type="text" name="q" placeholder="Cari produk..." value="<?= esc($keyword ?? '') ?>">
        <button type="submit">Search</button>

        <!-- Hidden untuk mempertahankan sorting -->
        <input type="hidden" name="sort" value="<?= esc($sort) ?>">
        <input type="hidden" name="order" value="<?= esc($order) ?>">
    </form>

    <!-- Tabel Produk -->
    <table border="1" cellpadding="8" cellspacing="0">
      <thead>
    <tr>
        <th><a href="?sort=name&order=asc">Nama</a></th>
        <th>Kategori</th>
        <th>Type Formula</th>
        <th>Unit</th>
        <th>price</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= esc($p['name']) ?></td>
        <td><?= esc($p['category']) ?></td>
        <td><?= esc($p['type_formula']) ?></td>
        <td><?= esc($p['unit']) ?></td>
        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td> 
        <td><?= esc($p['deskripsi']) ?></td>
        <td>
            <a href="/product/edit/<?= $p['id'] ?>">Edit</a> | 
            <a href="/product/delete/<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')">Delete</a>
        </td>
    </tr>
    <?php endforeach ?>
</tbody>

    </table>
</body>

</html>