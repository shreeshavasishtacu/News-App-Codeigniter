<?php

namespace App\Controllers\Api\V1;

use App\Models\CategoryModel;
use CodeIgniter\RESTful\ResourceController;

class CategoryController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $categories = (new CategoryModel())->getAllWithPublishedCounts();

        return $this->respond([
            'status' => 'success',
            'data'   => $categories,
        ], 200);
    }
}
