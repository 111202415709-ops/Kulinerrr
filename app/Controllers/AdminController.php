<?php

namespace App\Controllers;

use App\Models\CulinaryPlaceModel;
use App\Models\UserModel;
use App\Models\ReviewModel;
use App\Models\CategoryModel;
use App\Models\TagModel;

class AdminController extends BaseController
{
    protected $placeModel;
    protected $userModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->placeModel  = new CulinaryPlaceModel();
        $this->userModel   = new UserModel();
        $this->reviewModel = new ReviewModel();
    }

    public function dashboard()
    {
        $data = [
            'title'          => 'Admin Dashboard',
            'totalUsers'     => $this->userModel->where('is_active', true)->countAllResults(),
            'totalPlaces'    => $this->placeModel->countAllResults(),
            'pendingPlaces'  => $this->placeModel->where('status', 'pending')->countAllResults(),
            'pendingReviews' => $this->reviewModel->countAllResults(),
            'recentPlaces'   => $this->placeModel->select('culinary_places.*, users.username')
                                    ->join('users', 'users.id = culinary_places.user_id')
                                    ->orderBy('created_at', 'DESC')
                                    ->limit(5)
                                    ->findAll(),
            'topPlaces'      => $this->placeModel->getTopRatedPlaces(5),
            'categories'     => (new CategoryModel())->findAll(),
            'placeModel'     => $this->placeModel,
        ];

        return view('admin/dashboard', $data);
    }

    // MODERASI TEMPAT (ANTRIAN PENDING)
    public function moderation()
    {
        $data = [
            'title'  => 'Antrian Moderasi',
            'places' => $this->placeModel->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
                        ->join('categories', 'categories.id = culinary_places.category_id')
                        ->join('users', 'users.id = culinary_places.user_id')
                        ->where('culinary_places.status', 'pending')
                        ->findAll(),
        ];

        return view('admin/moderation', $data);
    }

    public function approve(int $id)
    {
        $place = $this->placeModel->find($id);
        if ($this->placeModel->update($id, ['status' => 'approved'])) {
            // KIRIM NOTIFIKASI KE KONTRIBUTOR
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->insert([
                'user_id' => $place['user_id'],
                'title'   => 'Tempat Kuliner Disetujui! 🎉',
                'message' => 'Selamat! Tempat "' . $place['name'] . '" telah disetujui oleh admin dan sekarang sudah tayang.',
                'type'    => 'success'
            ]);

            return redirect()->to('/admin/moderation')->with('success', 'Tempat berhasil disetujui.');
        }
        return redirect()->back()->with('error', 'Gagal memproses persetujuan.');
    }

    public function reject(int $id)
    {
        $place = $this->placeModel->find($id);
        if ($this->placeModel->update($id, ['status' => 'rejected'])) {
            // KIRIM NOTIFIKASI KE KONTRIBUTOR
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->insert([
                'user_id' => $place['user_id'],
                'title'   => 'Tempat Kuliner Ditolak ⚠️',
                'message' => 'Maaf, submission untuk "' . $place['name'] . '" belum dapat disetujui. Silakan cek kembali data Anda.',
                'type'    => 'danger'
            ]);

            return redirect()->to('/admin/moderation')->with('success', 'Tempat telah ditolak.');
        }
        return redirect()->back()->with('error', 'Gagal memproses penolakan.');
    }

    // MODERASI REVIEW
    public function indexReview()
    {
        $data = [
            'title'   => 'Moderasi Review',
            'reviews' => $this->reviewModel->select('reviews.*, culinary_places.name as place_name, users.username as reviewer_name')
                            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
                            ->join('users', 'users.id = reviews.user_id')
                            ->orderBy('reviews.created_at', 'DESC')
                            ->findAll(),
        ];

        return view('admin/moderation_review', $data);
    }

    public function deleteReview(int $id)
    {
        $review = $this->reviewModel->find($id);
        if ($review) {
            $placeId = $review['culinary_place_id'];
            $this->reviewModel->delete($id);
            $this->placeModel->updateRating($placeId);
            return redirect()->to('/admin/reviews')->with('success', 'Review berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Review tidak ditemukan.');
    }
}
