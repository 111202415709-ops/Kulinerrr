<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CulinaryPlaceModel;

class Places extends BaseController
{
    protected $placeModel;

    public function __construct()
    {
        $this->placeModel = new CulinaryPlaceModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status') ?? 'all';

        $builder = $this->placeModel
            ->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id');

        if ($status !== 'all') {
            $builder->where('culinary_places.status', $status);
        }

        $places = $builder->orderBy('culinary_places.created_at', 'DESC')->paginate(20);

        $data = [
            'title'  => 'Kelola Tempat',
            'places' => $places,
            'pager'  => $this->placeModel->pager,
            'status' => $status,
        ];

        return view('admin/places/index', $data);
    }

    public function pending()
    {
        $places = $this->placeModel->getPendingPlaces()->findAll();

        $data = [
            'title'  => 'Tempat Pending',
            'places' => $places,
        ];

        return view('admin/places/pending', $data);
    }

    public function approve(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            return redirect()->back()->with('error', 'Tempat tidak ditemukan.');
        }

        $this->placeModel->update($id, ['status' => 'approved']);

        return redirect()->back()->with('success', 'Tempat berhasil di-approve.');
    }

    public function reject(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            return redirect()->back()->with('error', 'Tempat tidak ditemukan.');
        }

        $this->placeModel->update($id, ['status' => 'rejected']);

        return redirect()->back()->with('success', 'Tempat berhasil di-reject.');
    }

    public function create()
    {
        $categoryModel = new \App\Models\CategoryModel();
        $tagModel = new \App\Models\TagModel();

        $data = [
            'title'      => 'Tambah Tempat Kuliner (Admin)',
            'categories' => $categoryModel->getActiveCategories(),
            'tags'       => $tagModel->getAllTags(),
        ];

        return view('admin/places/create', $data);
    }

    public function store()
    {
        $rules = [
            'name'          => 'required|min_length[3]|max_length[255]',
            'category_id'   => 'required|is_natural_no_zero',
            'address'       => 'required',
            'phone'         => 'permit_empty|max_length[20]',
            'opening_hours' => 'permit_empty|max_length[100]',
            'price_range'   => 'permit_empty|max_length[50]',
            'primary_photo' => 'uploaded[primary_photo]|max_size[primary_photo,2048]|is_image[primary_photo]|mime_in[primary_photo,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = $this->placeModel->createSlug($name);

        $data = [
            'user_id'       => session()->get('user_id'),
            'category_id'   => (int) $this->request->getPost('category_id'),
            'name'          => $name,
            'slug'          => $slug,
            'address'       => $this->request->getPost('address'),
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude') ?: null,
            'longitude'     => $this->request->getPost('longitude') ?: null,
            'phone'         => $this->request->getPost('phone'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'status'        => 'approved',
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $placeId = $this->placeModel->insert($data, true);

            if ($placeId) {
                // Handle Tags
                $tagIds = $this->request->getPost('tags') ?? [];
                if (is_array($tagIds)) {
                    $this->placeModel->setTagsForPlace((int) $placeId, $tagIds);
                }

                // Handle Primary Photo Upload
                $file = $this->request->getFile('primary_photo');
                if ($file && $file->isValid()) {
                    $fileService = new \App\Libraries\FileService();
                    $newName = $fileService->upload($file, 'uploads/places');

                    if ($newName) {
                        $photoModel = new \App\Models\PhotoModel();
                        $photoModel->insert([
                            'culinary_place_id' => $placeId,
                            'user_id'           => session()->get('user_id'),
                            'filename'          => $newName,
                            'is_primary'        => true,
                        ]);
                    }
                }

                $db->transComplete();

                if ($db->transStatus() === false) {
                    return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data (Database Error).');
                }

                return redirect()->to('/admin/places')->with('success', 'Tempat berhasil ditambahkan.');
            }
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan tempat: ' . $e->getMessage());
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan tempat.');
    }

    public function edit(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $categoryModel = new \App\Models\CategoryModel();
        $tagModel = new \App\Models\TagModel();
        $photoModel = new \App\Models\PhotoModel();
        
        $selectedTags = array_column($this->placeModel->getTagsForPlace($id), 'id');
        $photos = $photoModel->getPhotosForPlace($id);

        $data = [
            'title'        => 'Edit Tempat Kuliner (Admin)',
            'place'        => $place,
            'categories'   => $categoryModel->getActiveCategories(),
            'tags'         => $tagModel->getAllTags(),
            'selectedTags' => $selectedTags,
            'photos'       => $photos,
        ];

        return view('admin/places/edit', $data);
    }

    public function update(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name'          => 'required|min_length[3]|max_length[255]',
            'category_id'   => 'required|is_natural_no_zero',
            'address'       => 'required',
            'primary_photo' => 'permit_empty|max_size[primary_photo,2048]|is_image[primary_photo]|mime_in[primary_photo,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'category_id'   => (int) $this->request->getPost('category_id'),
            'address'       => $this->request->getPost('address'),
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude') ?: null,
            'longitude'     => $this->request->getPost('longitude') ?: null,
            'phone'         => $this->request->getPost('phone'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'status'        => $this->request->getPost('status') ?? $place['status'],
        ];

        if ($data['name'] !== $place['name']) {
            $data['slug'] = $this->placeModel->createSlug($data['name']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $this->placeModel->update($id, $data);

            // Handle Tags
            $tagIds = $this->request->getPost('tags') ?? [];
            if (is_array($tagIds)) {
                $this->placeModel->setTagsForPlace($id, $tagIds);
            }

            // Handle Primary Photo Upload
            $file = $this->request->getFile('primary_photo');
            if ($file && $file->isValid()) {
                $fileService = new \App\Libraries\FileService();
                $photoModel = new \App\Models\PhotoModel();
                
                // Get old primary photo if exists
                $oldPrimary = $photoModel->getPrimaryPhoto($id);
                
                $newName = $fileService->upload($file, 'uploads/places');

                if ($newName) {
                    if ($oldPrimary) {
                        // Delete old physical file
                        $fileService->delete($oldPrimary['filename'], 'uploads/places');
                        
                        // Update existing record
                        $photoModel->update($oldPrimary['id'], [
                            'filename' => $newName,
                            'user_id'  => session()->get('user_id'),
                        ]);
                    } else {
                        // Insert new record
                        $photoModel->insert([
                            'culinary_place_id' => $id,
                            'user_id'           => session()->get('user_id'),
                            'filename'          => $newName,
                            'is_primary'        => true,
                        ]);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data (Database Error).');
            }

            return redirect()->to('/admin/places')->with('success', 'Tempat berhasil diperbarui.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui tempat: ' . $e->getMessage());
        }
    }

    public function delete(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            return redirect()->back()->with('error', 'Tempat tidak ditemukan.');
        }

        $photoModel = new \App\Models\PhotoModel();
        $photos = $photoModel->getPhotosForPlace($id);

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $fileService = new \App\Libraries\FileService();
            // Delete photos from disk
            foreach ($photos as $photo) {
                $fileService->delete($photo['filename'], 'uploads/places');
            }

            // Delete database records (assuming cascade delete is NOT set, or we do it manually)
            // CulinaryPlaceModel delete will handle tags if we set up relations, but here we do it manually
            $db->table('culinary_place_tags')->where('culinary_place_id', $id)->delete();
            $db->table('photos')->where('culinary_place_id', $id)->delete();
            $db->table('reviews')->where('culinary_place_id', $id)->delete();
            $this->placeModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal menghapus tempat (Database Error).');
            }

            return redirect()->to('/admin/places')->with('success', 'Tempat berhasil dihapus.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menghapus tempat: ' . $e->getMessage());
        }
    }
}
