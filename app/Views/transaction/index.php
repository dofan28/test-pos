<h2>Transaksi POS</h2>

<form method="post" action="/transaction/calculate">
    <label>Pilih Produk:</label>
    <select name="product_id" id="product" onchange="toggleForm()" required>
        <option value="">-- Pilih Produk --</option>
        <?php foreach ($products as $p): ?>
            <option value="<?= $p['id'] ?>" data-type="<?= $p['type_formula'] ?>">
                <?= $p['name'] ?> (Rp <?= number_format($p['price'],0,',','.') ?>/<?= $p['unit'] ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <div id="unitForm" style="display:none;">
        <label>Qty:</label>
        <input type="number" name="qty" min="1" value="1">
    </div>

    <div id="areaForm" style="display:none;">
        <label>Panjang:</label>
        <input type="number" step="0.01" name="panjang">
        <label>Lebar:</label>
        <input type="number" step="0.01" name="lebar">
    </div>

    <br>
    <button type="submit">Hitung</button>
</form>

<script>
    function toggleForm() {
        let select = document.getElementById('product');
        let type   = select.options[select.selectedIndex].dataset.type;

        document.getElementById('unitForm').style.display = (type === 'unit') ? 'block' : 'none';
        document.getElementById('areaForm').style.display = (type === 'area') ? 'block' : 'none';
    }
</script>
