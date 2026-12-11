<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Inventory extends BaseController
{
    public function index(): string
    {
        helper('form');

        $db = db_connect();
        $products = $db->table('products')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $stats = $db->table('products')
            ->select(
                'COUNT(*) AS product_count, COALESCE(SUM(stock), 0) AS total_stock, COALESCE(SUM(stock * purchase_price), 0) AS stock_value, ' .
                'COALESCE(SUM(CASE WHEN stock > 0 AND stock <= minimum_stock THEN 1 ELSE 0 END), 0) AS low_count, ' .
                'COALESCE(SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END), 0) AS out_count',
                false
            )
            ->get()
            ->getRowArray();

        $movements = $db->table('stock_movements AS m')
            ->select('m.id, m.type, m.quantity, m.note, m.created_at, p.name AS product_name, p.sku, p.unit')
            ->join('products AS p', 'p.id = m.product_id')
            ->orderBy('m.created_at', 'DESC')
            ->orderBy('m.id', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        $lowStock = array_values(array_filter(
            $products,
            static fn (array $product): bool => (int) $product['stock'] > 0
                && (int) $product['stock'] <= (int) $product['minimum_stock']
        ));

        return view('inventory/dashboard', [
            'products'       => $products,
            'movements'      => $movements,
            'lowStock'       => $lowStock,
            'stats'          => $stats,
            'lowStockCount'  => (int) $stats['low_count'],
            'adminName'      => session()->get('fullName') ?? 'Admin Gudang',
        ]);
    }

    public function newProduct(): string
    {
        helper('form');

        return view('inventory/product_form', [
            'product' => [
                'id'             => '',
                'sku'            => '',
                'name'           => '',
                'category'       => 'Umum',
                'unit'           => 'pcs',
                'stock'          => 0,
                'minimum_stock'  => 5,
                'purchase_price' => 0,
                'location'       => '',
            ],
            'isEdit' => false,
        ]);
    }

    public function editProduct(int $id): string|RedirectResponse
    {
        helper('form');

        $product = db_connect()->table('products')->where('id', $id)->get()->getRowArray();
        if ($product === null) {
            return redirect()->to(site_url('/'))->with('error', 'Barang yang ingin diedit tidak ditemukan.');
        }

        return view('inventory/product_form', [
            'product' => $product,
            'isEdit'  => true,
        ]);
    }

    public function saveProduct(int $id = 0): RedirectResponse
    {
        $id = $id ?: (int) $this->request->getPost('id');
        $rules = [
            'sku'            => 'required|max_length[50]|is_unique[products.sku,id,' . $id . ']',
            'name'           => 'required|max_length[150]',
            'category'       => 'required|max_length[100]',
            'unit'           => 'required|max_length[30]',
            'stock'          => 'required|integer|greater_than_equal_to[0]',
            'minimum_stock'  => 'required|integer|greater_than_equal_to[0]',
            'purchase_price' => 'required|decimal|greater_than_equal_to[0]',
            'location'       => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            $destination = $id > 0 ? 'products/' . $id . '/edit' : 'products/new';
            return redirect()->to(site_url($destination))->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $data = [
            'sku'            => trim((string) $this->request->getPost('sku')),
            'name'           => trim((string) $this->request->getPost('name')),
            'category'       => trim((string) $this->request->getPost('category')),
            'unit'           => trim((string) $this->request->getPost('unit')),
            'stock'          => (int) $this->request->getPost('stock'),
            'minimum_stock'  => (int) $this->request->getPost('minimum_stock'),
            'purchase_price' => $this->request->getPost('purchase_price'),
            'location'       => trim((string) $this->request->getPost('location')) ?: null,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $db->transBegin();
            $previous = $db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if ($previous === null) {
                $db->transRollback();
                return redirect()->to(site_url('/'))->with('error', 'Barang yang ingin diperbarui tidak ditemukan.');
            }

            $db->table('products')->where('id', $id)->update($data);
            $stockChange = (int) $data['stock'] - (int) $previous['stock'];
            if ($stockChange !== 0) {
                $db->table('stock_movements')->insert([
                    'product_id' => $id,
                    'type'       => 'penyesuaian',
                    'quantity'   => abs($stockChange),
                    'note'       => 'Penyesuaian stok dari halaman edit barang',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->to(site_url('products/' . $id . '/edit'))->withInput()->with('error', 'Perubahan barang gagal disimpan.');
            }
            $db->transCommit();

            return redirect()->to(site_url('/'))->with('success', 'Data barang berhasil diperbarui.');
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $db->table('products')->insert($data);

        return redirect()->to(site_url('/'))->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function deleteProduct(int $id): RedirectResponse
    {
        $db = db_connect();
        $product = $db->table('products')->where('id', $id)->get()->getRowArray();

        if ($product === null) {
            return redirect()->to(site_url('/'))->with('error', 'Barang tidak ditemukan.');
        }

        if ($db->table('stock_movements')->where('product_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('/'))->with('error', 'Barang memiliki riwayat transaksi dan tidak dapat dihapus.');
        }

        $db->table('products')->where('id', $id)->delete();

        return redirect()->to(site_url('/'))->with('success', 'Barang berhasil dihapus.');
    }

    public function saveMovement(): RedirectResponse
    {
        $rules = [
            'product_id' => 'required|integer|greater_than[0]',
            'type'       => 'required|in_list[masuk,keluar]',
            'quantity'   => 'required|integer|greater_than[0]',
            'note'       => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('/'))->withInput()->with('errors', $this->validator->getErrors())->with('open_modal', 'movement');
        }

        return $this->applyMovement(
            (int) $this->request->getPost('product_id'),
            (string) $this->request->getPost('type'),
            (int) $this->request->getPost('quantity'),
            trim((string) $this->request->getPost('note')) ?: null
        );
    }

    public function quickStock(int $id): RedirectResponse
    {
        $rules = [
            'type'     => 'required|in_list[masuk,keluar]',
            'quantity' => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('/'))->with('error', 'Jumlah perubahan stok tidak valid.');
        }

        return $this->applyMovement(
            $id,
            (string) $this->request->getPost('type'),
            (int) $this->request->getPost('quantity'),
            'Perubahan stok cepat'
        );
    }

    private function applyMovement(int $productId, string $type, int $quantity, ?string $note): RedirectResponse
    {
        $db = db_connect();

        $db->transBegin();
        $product = $db->query('SELECT id, stock, name FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();

        if ($product === null) {
            $db->transRollback();
            return redirect()->to(site_url('/'))->with('error', 'Barang tidak ditemukan.');
        }

        if ($type === 'keluar' && $quantity > (int) $product['stock']) {
            $db->transRollback();
            return redirect()->to(site_url('/'))->with('error', 'Stok ' . $product['name'] . ' tidak mencukupi untuk transaksi keluar.');
        }

        $newStock = $type === 'masuk'
            ? (int) $product['stock'] + $quantity
            : (int) $product['stock'] - $quantity;

        $db->table('products')
            ->where('id', $productId)
            ->update(['stock' => $newStock, 'updated_at' => date('Y-m-d H:i:s')]);
        $db->table('stock_movements')->insert([
            'product_id' => $productId,
            'type'       => $type,
            'quantity'   => $quantity,
            'note'       => $note,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->to(site_url('/'))->with('error', 'Transaksi gagal disimpan. Silakan coba kembali.');
        }

        $db->transCommit();

        return redirect()->to(site_url('/'))->with('success', 'Transaksi stok berhasil dicatat.');
    }
}
