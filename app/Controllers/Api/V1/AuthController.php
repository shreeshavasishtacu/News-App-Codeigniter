<?php

namespace App\Controllers\Api\V1;

use App\Libraries\ApiAuthContext;
use App\Models\ApiTokenModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $payload  = $this->request->getJSON(true) ?? $this->request->getPost();
        $email    = strtolower(trim((string)($payload['email'] ?? '')));
        $password = (string)($payload['password'] ?? '');

        if ($email === '' || $password === '') {
            return $this->failValidationErrors([
                'email'    => $email === '' ? 'Email is required.' : '',
                'password' => $password === '' ? 'Password is required.' : '',
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return $this->failUnauthorized('Invalid email or password.');
        }

        $tokenModel = new ApiTokenModel();
        $token      = $tokenModel->issueToken((int)$user['id'], (string)($payload['device'] ?? 'api-client'));

        return $this->respond([
            'status'  => 'success',
            'message' => 'Authentication successful.',
            'data'    => [
                'token_type' => 'Bearer',
                'token'      => $token,
                'user'       => [
                    'id'    => (int)$user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ],
            ],
        ], 200);
    }

    public function me()
    {
        $user = ApiAuthContext::user();
        return $this->respond([
            'status' => 'success',
            'data'   => [
                'id'    => (int)$user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
        ], 200);
    }

    public function logout()
    {
        $token = ApiAuthContext::token();
        if ($token !== null) {
            (new ApiTokenModel())->revokeToken($token);
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Token revoked.',
        ], 200);
    }
}
