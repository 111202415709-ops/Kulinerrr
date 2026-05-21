<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class ApiFilter implements FilterInterface
{
    use ResponseTrait;

    public function before(RequestInterface $request, $arguments = null)
    {
        // Try to get API Key from header or query string as backup
        $apiKey = $request->getHeaderLine('X-API-KEY');
        
        if (empty($apiKey)) {
            $apiKey = $request->getGet('api_key');
        }

        if (empty($apiKey)) {
            return service('response')->setStatusCode(401)->setJSON([
                'status'  => 401,
                'error'   => 'Unauthorized',
                'message' => 'API Key is missing. Please provide X-API-KEY in header.'
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->getUserByApiKey($apiKey);

        if (!$user) {
            return service('response')->setStatusCode(401)->setJSON([
                'status'  => 401,
                'error'   => 'Unauthorized',
                'message' => 'Invalid API Key provided.'
            ]);
        }

        if (!$user['is_active']) {
            return service('response')->setStatusCode(403)->setJSON([
                'status'  => 403,
                'error'   => 'Forbidden',
                'message' => 'Your account/API key is currently inactive.'
            ]);
        }

        // Store user in request for later use in controllers
        $request->user = $user;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here if needed
    }
}
