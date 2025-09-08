<h1>Edit Produk</h1>
<form action="/product/update/<?= $product['id'] ?>" method="post">
    <p>Nama: <input type="text" name="name" value="<?= esc($product['name']) ?>" required></p>
<p>Kategori: <input type="text" name="category" value="<?= esc($product['category']) ?>" required></p>
<p>Type Formula:
    <select name="type_formula">
        <option value="unit" <?= $product['type_formula']=='unit'?'selected':'' ?>>Unit</option>
        <option value="area" <?= $product['type_formula']=='area'?'selected':'' ?>>Area</option>
    </select>
</p>
<p>Unit: <input type="text" name="unit" value="<?= esc($product['unit']) ?>" required></p>
<p>Harga: <input type="number" name="price" step="0.01" value="<?= esc($product['price']) ?>" required></p>
<p>Deskripsi: <textarea name="deskripsi"><?= esc($product['deskripsi']) ?></textarea></p>
<button type="submit">Update</button>

</form>
