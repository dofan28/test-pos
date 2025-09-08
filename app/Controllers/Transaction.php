<?php

// namespace App\Controllers;

// class Transaction extends BaseController
// {
//     public function index()
//     {
//         return view('transaction/index');
//     }

//     public function calculate()
//     {
//         $type   = $this->request->getPost('type'); // unit atau area
//         $price  = (float) $this->request->getPost('price');
//         $total  = 0;

//         if ($type === 'unit') {
//             $qty   = (int) $this->request->getPost('qty');
//             $total = $qty * $price;
//         } elseif ($type === 'area') {
//             $panjang = (float) $this->request->getPost('panjang');
//             $lebar   = (float) $this->request->getPost('lebar');
//             $total   = $panjang * $lebar * $price;
//         }

//         return view('transaction/result', [
//             'type'  => $type,
//             'price' => $price,
//             'total' => $total,
//             'input' => $this->request->getPost()
//         ]);
//     }
// }



namespace App\Controllers;

use App\Models\ProductModel;

class Transaction extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        // ambil semua produk untuk dipilih di form
        $products = $this->productModel->findAll();
        return view('transaction/index', ['products' => $products]);
    }

    public function calculate()
    {
        $productId = $this->request->getPost('product_id');
        $product   = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $total = 0;

        if ($product['type_formula'] === 'unit') {
            $qty   = (int) $this->request->getPost('qty');
            $total = $qty * $product['price'];
        } elseif ($product['type_formula'] === 'area') {
            $panjang = (float) $this->request->getPost('panjang');
            $lebar   = (float) $this->request->getPost('lebar');
            $total   = $panjang * $lebar * $product['price'];
        }

        return view('transaction/result', [
            'product' => $product,
            'total'   => $total,
            'input'   => $this->request->getPost()
        ]);
    }
}
