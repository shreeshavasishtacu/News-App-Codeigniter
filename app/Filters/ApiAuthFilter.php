<?php

namespace App\Filters;

use App\Libraries\ApiAuthContext;
use App\Models\ApiTokenModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        ApiAuthContext::reset();

        $header = $request->getHeaderLine('Authorization');
        if (!preg_match('/^Bearer\s+([A-Fa-f0-9]+)$/i', trim($header), $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Missing or malformed Bearer token.',
                ]);
        }

        $plainToken = $matches[1];
        $tokenModel = new ApiTokenModel();
        $user       = $tokenModel->findValidUserByToken($plainToken);

        if (!$user) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Invalid or expired API token.',
                ]);
        }

        if (!empty($arguments) && !in_array($user['role'], $arguments, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Insufficient role permissions for this endpoint.',
                ]);
        }

        ApiAuthContext::set($user, $plainToken);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
