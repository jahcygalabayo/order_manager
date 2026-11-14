<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Filters\V1\ProductFilter;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class UserProductsController extends ApiController
{
    public function index(User $user, ProductFilter $filters)
    {
        return ProductResource::collection(
            Product::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }
}
