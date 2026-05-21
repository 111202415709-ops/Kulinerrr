<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CulinaryPlaceModel;
use App\Models\FavoriteModel;
use App\Models\ReviewModel;
use App\Models\TagModel;

class Home extends BaseController
{
    public function index()
    {
        $categoryModel      = new CategoryModel();
        $culinaryPlaceModel = new CulinaryPlaceModel();

        // Ambil data yang statusnya 'approved'
        $places = $culinaryPlaceModel->getApprovedPlacesWithPhotos()
                                     ->orderBy('distance', 'ASC')
                                     ->limit(8)
                                     ->find();

        // DEBUG: Hapus tanda // di bawah ini untuk melihat apakah data berhasil ditarik
         //dd($places); 

        $data = [
            'title'          => 'Beranda',
            'categories'     => $categoryModel->getActiveCategories(),
            'featuredPlaces' => $places,
            'hideSidebar'    => true, // AKTIFKAN FULL-WIDTH
        ];

        return view('home/index', $data);
    }

    public function browse()
    {
        $categoryModel      = new CategoryModel();
        $culinaryPlaceModel = new CulinaryPlaceModel();
        $tagModel           = new TagModel();

        $categoryId = $this->request->getGet('category');
        $tagId      = $this->request->getGet('tag');
        $keyword    = $this->request->getGet('q');
        $sort       = $this->request->getGet('sort') ?? 'rating';

        // Gunakan method yang sudah menyertakan foto
        $builder = $culinaryPlaceModel->getApprovedPlacesWithPhotos();

        if ($categoryId) {
            $builder->where('culinary_places.category_id', $categoryId);
        }

        // Filter by tag (many-to-many)
        if ($tagId) {
            $builder->join('culinary_place_tags', 'culinary_place_tags.culinary_place_id = culinary_places.id')
                ->where('culinary_place_tags.tag_id', $tagId);
        }

        // Keyword search - grouped to avoid bypassing status='approved' filter
        if ($keyword) {
            $builder->groupStart()
                ->like('culinary_places.name', $keyword)
                ->orLike('culinary_places.address', $keyword)
                ->orLike('culinary_places.description', $keyword)
                ->groupEnd();
        }

        switch ($sort) {
            case 'name':
                $builder->orderBy('culinary_places.name', 'ASC');
                break;
            case 'newest':
                $builder->orderBy('culinary_places.created_at', 'DESC');
                break;
            default:
                $builder->orderBy('culinary_places.average_rating', 'DESC');
        }

        $places = $builder->paginate(12, 'default');
        
        // JIKA MASIH KOSONG, AKTIFKAN BARIS DI BAWAH INI (Hapus //)
        // dd($places); 

        $data = [
            'title'            => 'Browse Kuliner',
            'places'           => $places,
            'categories'       => $categoryModel->getActiveCategories(),
            'tags'             => $tagModel->getAllTags(),
            'pager'            => $culinaryPlaceModel->pager,
            'selectedCategory' => $categoryId,
            'selectedTag'      => $tagId,
            'keyword'          => $keyword,
            'sort'             => $sort,
            'hideSidebar'      => true, // AKTIFKAN FULL-WIDTH
        ];

        return view('home/browse', $data);
    }

    public function detail(string $slug)
    {
        $culinaryPlaceModel = new CulinaryPlaceModel();
        $reviewModel        = new ReviewModel();
        $favoriteModel      = new FavoriteModel();

        $place = $culinaryPlaceModel->getPlaceBySlug($slug);

        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat kuliner tidak ditemukan');
        }

        $reviews = $reviewModel->select('reviews.*, users.username as reviewer_name')
                               ->join('users', 'users.id = reviews.user_id')
                               ->where('culinary_place_id', $place['id'])
                               ->where('is_approved', true)
                               ->orderBy('created_at', 'DESC')
                               ->findAll();
        $tags    = $culinaryPlaceModel->getTagsForPlace($place['id']);
        $photos  = $culinaryPlaceModel->getPhotosForPlace($place['id']);

        $isFavorited = false;
        if (session()->has('user_id')) {
            $isFavorited = $favoriteModel->isFavorited(session()->get('user_id'), $place['id']);
        }

        $data = [
            'title'       => esc($place['name']),
            'place'       => $place,
            'reviews'     => $reviews,
            'tags'        => $tags,
            'photos'      => $photos,
            'isFavorited' => $isFavorited,
        ];

        return view('home/detail', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('q');

        if (!$keyword) {
            return redirect()->to('/browse');
        }

        $culinaryPlaceModel = new CulinaryPlaceModel();

        $results = $culinaryPlaceModel->searchPlaces($keyword)->paginate(12);

        $data = [
            'title'   => 'Hasil Pencarian: ' . esc($keyword),
            'places'  => $results,
            'keyword' => $keyword,
            'pager'   => $culinaryPlaceModel->pager,
        ];

        return view('home/search', $data);
    }
}
