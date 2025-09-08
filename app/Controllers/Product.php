<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Product extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // List produk dengan sorting
    public function index()
    {
        $productModel = new ProductModel();

        $keyword = $this->request->getGet('q');
        $sort = $this->request->getGet('sort') ?? 'id';
        $order = $this->request->getGet('order') ?? 'asc';

        $builder = $productModel;

        if ($keyword) {
            $builder = $builder
                ->groupStart()
                ->like('name', $keyword)
                ->orLike('category', $keyword)
                ->orLike('type_formula', $keyword)
                ->orLike('unit', $keyword)
                ->orLike('deskripsi', $keyword)
                ->groupEnd();
        }

        $products = $builder->orderBy($sort, $order)->findAll();

        return view('product/index', [
            'products' => $products,
            'keyword' => $keyword,
            'sort' => $sort,
            'order' => $order
        ]);
    }

    public function create()
    {
        return view('product/create');
    }



    // Form edit produk
    public function edit($id)
    {
        $data['product'] = $this->productModel->find($id);
        return view('product/edit', $data);
    }

    public function store()
    {
        $this->productModel->save([
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'type_formula' => $this->request->getPost('type_formula'),
            'unit' => $this->request->getPost('unit'),
            'price' => $this->request->getPost('price'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('/product');
    }

    // Update produk



    // Update produk
    public function update($id)
    {
        $this->productModel->update($id, [
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'type_formula' => $this->request->getPost('type_formula'),
            'unit' => $this->request->getPost('unit'),
            'price' => $this->request->getPost('price'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/product');
    }


    // Hapus produk
    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/product');
    }
}
