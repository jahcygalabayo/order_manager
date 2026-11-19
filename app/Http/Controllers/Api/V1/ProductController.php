<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use App\Http\Filters\V1\ProductFilter;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use Illuminate\Http\Request;


class ProductController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
   public function index(ProductFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?product=*x*, ?include=author ...)
        return ProductResource::collection(
            Product::filter($filters)->paginate()
        );
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
    // Ask ProductPolicy::store() (checks the ability stored in the token)
        if ($this->isAble('store', Product::class)) {
            return new ProductResource(
                Product::create($request->mappedAttributes())
            );
        }   

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        if ($this->include('author')) {
            return new ProductResource($product->load('author'));
        }

        return new ProductResource($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
    // Ask ProductPolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Product $product)
    {
        if ($this->isAble('delete', $product)) {
            $product->delete();

            return $this->ok('Product successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }

    public function replace(ReplaceProductRequest $request, Product $product)
    {
        if ($this->isAble('replace', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }
}
