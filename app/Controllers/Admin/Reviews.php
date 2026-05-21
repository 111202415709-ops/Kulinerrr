<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CulinaryPlaceModel;
use App\Models\ReviewModel;

class Reviews extends BaseController
{
    protected $reviewModel;
    protected $placeModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->placeModel  = new CulinaryPlaceModel();
    }

    public function index()
    {
        $data = [
            'title'          => 'Kelola Review',
            'pendingReviews' => $this->reviewModel->getPendingReviews(),
        ];

        return view('admin/reviews/index', $data);
    }

    public function approve(int $id)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return redirect()->back()->with('error', 'Review tidak ditemukan.');
        }

        $this->reviewModel->update($id, ['is_approved' => true]);
        $this->placeModel->updateRating((int) $review['culinary_place_id']);

        return redirect()->back()->with('success', 'Review berhasil di-approve.');
    }

    public function delete(int $id)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return redirect()->back()->with('error', 'Review tidak ditemukan.');
        }

        $placeId = (int) $review['culinary_place_id'];
        $this->reviewModel->delete($id);
        $this->placeModel->updateRating($placeId);

        return redirect()->back()->with('success', 'Review berhasil dihapus.');
    }
}
