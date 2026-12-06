<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Kategori acara (PRD 9.3 "Event Categories"). Hanya admin. */
class CategoryController extends BaseController
{
    public function index(): string
    {
        $edit = (int) $this->request->getGet('edit');

        return view('admin/categories/index', [
            'title'      => 'Kategori Acara',
            'categories' => db_connect()->query(
                'SELECT c.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id AND e.deleted_at IS NULL) AS total_events
                   FROM event_categories c WHERE c.deleted_at IS NULL ORDER BY c.category_name'
            )->getResultArray(),
            'editing' => $edit ? (new EventCategoryModel())->find($edit) : null,
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('category_name'));
        if ($this->nameTaken($name)) {
            return $this->backWithErrors('Kategori "' . $name . '" sudah ada.');
        }

        $id = (new EventCategoryModel())->insert(['category_name' => $name, 'description' => trim((string) $this->request->getPost('description')) ?: null]);
        log_activity('category_create', 'Menambah kategori acara #' . $id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update($id = null)
    {
        $cat = $this->find((int) $id);
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('category_name'));
        if ($this->nameTaken($name, (int) $cat['id'])) {
            return $this->backWithErrors('Kategori "' . $name . '" sudah ada.');
        }

        (new EventCategoryModel())->update($cat['id'], ['category_name' => $name, 'description' => trim((string) $this->request->getPost('description')) ?: null]);
        log_activity('category_update', 'Mengubah kategori acara #' . $cat['id']);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $cat = $this->find((int) $id);
        if (db_connect()->table('events')->where('category_id', $cat['id'])->where('deleted_at', null)->countAllResults() > 0) {
            return $this->backWithErrors('Kategori masih dipakai oleh acara. Pindahkan acara ke kategori lain terlebih dahulu.');
        }

        (new EventCategoryModel())->delete($cat['id']);
        log_activity('category_delete', 'Menghapus kategori acara #' . $cat['id']);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }

    private function find(int $id): array
    {
        $cat = (new EventCategoryModel())->find($id);
        if (! $cat) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $cat;
    }

    private function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        $q = db_connect()->table('event_categories')->where('LOWER(category_name)', mb_strtolower($name))->where('deleted_at', null);
        if ($ignoreId) {
            $q->where('id !=', $ignoreId);
        }

        return $q->countAllResults() > 0;
    }

    private function rules(): array
    {
        return [
            'category_name' => ['label' => 'Nama kategori', 'rules' => 'required|min_length[2]|max_length[100]'],
            'description'   => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }
}
