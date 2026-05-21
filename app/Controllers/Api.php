<?php

namespace App\Controllers;

use App\Models\CulinaryPlaceModel;
use App\Models\PhotoModel;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Api extends ResourceController
{
    use ResponseTrait;

    protected $modelName = 'App\Models\CulinaryPlaceModel';
    protected $format    = 'json';

    /**
     * @OA\Get(
     *     path="/api/places",
     *     summary="List all culinary places",
     *     tags={"Places"},
     *     @OA\Parameter(
     *         name="X-API-KEY",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="Success"),
     *     @OA\Response(response="401", description="Unauthorized")
     * )
     */
    public function index()
    {
        $cache = service('cache');
        $cacheKey = 'api_places_all';

        if (! $data = $cache->get($cacheKey)) {
            $data = $this->model->select('culinary_places.*, categories.name as category_name')
                ->join('categories', 'categories.id = culinary_places.category_id')
                ->where('culinary_places.status', 'approved')
                ->findAll();

            foreach ($data as &$place) {
                $place['primary_photo'] = $this->getPrimaryPhotoUrl($place['id']);
            }

            // Cache for 5 minutes
            $cache->save($cacheKey, $data, 300);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Success',
            'data'    => $data
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/places/{id}",
     *     summary="Get detail of a culinary place",
     *     tags={"Places"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="X-API-KEY",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="Success"),
     *     @OA\Response(response="404", description="Not Found")
     * )
     */
    public function show($id = null)
    {
        $cache = service('cache');
        $cacheKey = 'api_place_' . $id;

        if (! $data = $cache->get($cacheKey)) {
            $data = $this->model->getPlaceWithDetails((int) $id);

            if (!$data) {
                return $this->failNotFound('Place not found');
            }

            $data['photos'] = $this->getAllPhotosUrls($id);
            $data['tags'] = $this->model->getTagsForPlace($id);

            $cache->save($cacheKey, $data, 300);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Success',
            'data'    => $data
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/places",
     *     summary="Create a new culinary place",
     *     tags={"Places"},
     *     @OA\Parameter(
     *         name="X-API-KEY",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","category_id","address"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="category_id", type="integer"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="description", type="string")
     *         )
     *     ),
     *     @OA\Response(response="201", description="Created"),
     *     @OA\Response(response="400", description="Bad Request")
     * )
     */
    public function create()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required|is_natural_no_zero',
            'address'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $data['slug'] = $this->model->createSlug($data['name']);
        $data['user_id'] = $this->request->user['id']; // From ApiFilter
        $data['status'] = 'pending';

        try {
            $id = $this->model->insert($data);
            if ($id) {
                // Clear cache
                service('cache')->delete('api_places_all');
                
                return $this->respondCreated([
                    'status'  => 201,
                    'message' => 'Place created successfully',
                    'data'    => ['id' => $id]
                ]);
            }
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }

        return $this->fail('Failed to create place');
    }

    /**
     * @OA\Put(
     *     path="/api/places/{id}",
     *     summary="Update a culinary place",
     *     tags={"Places"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="X-API-KEY",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="Updated"),
     *     @OA\Response(response="404", description="Not Found")
     * )
     */
    public function update($id = null)
    {
        $place = $this->model->find($id);
        if (!$place) {
            return $this->failNotFound('Place not found');
        }

        $data = $this->request->getRawInput();
        
        if (isset($data['name']) && $data['name'] !== $place['name']) {
            $data['slug'] = $this->model->createSlug($data['name']);
        }

        try {
            if ($this->model->update($id, $data)) {
                // Clear cache
                service('cache')->delete('api_places_all');
                service('cache')->delete('api_place_' . $id);

                return $this->respond([
                    'status'  => 200,
                    'message' => 'Place updated successfully'
                ]);
            }
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }

        return $this->fail('Failed to update place');
    }

    /**
     * @OA\Delete(
     *     path="/api/places/{id}",
     *     summary="Delete a culinary place",
     *     tags={"Places"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="X-API-KEY",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="Deleted"),
     *     @OA\Response(response="404", description="Not Found")
     * )
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Place not found');
        }

        if ($this->model->delete($id)) {
            // Clear cache
            service('cache')->delete('api_places_all');
            service('cache')->delete('api_place_' . $id);

            return $this->respondDeleted([
                'status'  => 200,
                'message' => 'Place deleted successfully'
            ]);
        }

        return $this->fail('Failed to delete place');
    }

    /**
     * @OA\Get(
     *     path="/api/public/kuliner",
     *     summary="Get nearby culinary places (Public)",
     *     tags={"Public"},
     *     @OA\Parameter(name="lat", in="query", required=false, @OA\Schema(type="number")),
     *     @OA\Parameter(name="lng", in="query", required=false, @OA\Schema(type="number")),
     *     @OA\Parameter(name="radius", in="query", required=false, @OA\Schema(type="integer", default=5)),
     *     @OA\Response(response="200", description="Success")
     * )
     */
    public function getKuliner()
    {
        $lat    = $this->request->getGet('lat');
        $lng    = $this->request->getGet('lng');
        $radius = $this->request->getGet('radius') ?? 5;

        $builder = $this->model->select('culinary_places.*, categories.name as category_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->where('culinary_places.status', 'approved');

        if ($lat && $lng) {
            $builder->select("(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude)))) AS distance");
            $builder->having('distance <=', $radius);
            $builder->orderBy('distance', 'ASC');
        } else {
            $builder->orderBy('average_rating', 'DESC');
        }

        $places = $builder->findAll();

        foreach ($places as &$place) {
            $place['primary_photo'] = $this->getPrimaryPhotoUrl($place['id']);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Success',
            'data'    => $places
        ]);
    }

    private function getPrimaryPhotoUrl($placeId)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->getPrimaryPhoto($placeId);
        return $photo ? base_url('uploads/places/' . $photo['filename']) : base_url('assets/img/default-place.jpg');
    }

    private function getAllPhotosUrls($placeId)
    {
        $photoModel = new PhotoModel();
        $photos = $photoModel->getPhotosForPlace($placeId);
        return array_map(function($p) {
            return base_url('uploads/places/' . $p['filename']);
        }, $photos);
    }
}
