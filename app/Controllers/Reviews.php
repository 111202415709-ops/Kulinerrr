<?php

namespace App\Controllers;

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

    public function store(int $placeId)
    {
        // Cek login via filter, tapi validasi role di sini
        if (session()->get('role') === 'contributor') {
            $place = $this->placeModel->find($placeId);
            if ((int)$place['user_id'] === (int)session()->get('user_id')) {
                return redirect()->back()->with('error', 'Anda tidak bisa mereview toko sendiri.');
            }
        }

        $rules = [
            'rating'      => 'required|is_natural_no_zero|less_than_equal_to[5]',
            'review_text' => 'required|min_length[5]|max_length[2000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->insert([
            'culinary_place_id' => $placeId,
            'user_id'           => session()->get('user_id'),
            'rating'            => $this->request->getPost('rating'),
            'review_text'       => $this->request->getPost('review_text'),
            'is_approved'       => true
        ]);

        // Recalculate average rating
        $this->placeModel->updateRating($placeId);

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim!');
    }
}
