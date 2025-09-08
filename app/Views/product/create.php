<h1>Tambah Produk</h1>
<form action="/product/store" method="post">
    <p>Nama: <input type="text" name="name" required></p>
    <p>Kategori: <input type="text" name="category" required></p>
    <p>Type Formula:
        <select name="type_formula">
            <option value="unit">Unit</option>
            <option value="area">Area</option>
        </select>
    </p>
    <p>Unit: <input type="text" name="unit" required></p>
    <p>Harga: <input type="number" name="price" step="0.01" required></p>
    <p>Deskripsi: <textarea name="deskripsi"></textarea></p>
    <button type="submit">Simpan</button>

</form>