<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends BaseProductRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a product. "sometimes" means:
     * validate the field only when it was sent.
     */
    public function rules(): array
    {
        $rules = [
        'data.attributes.product' => 'sometimes|string',
        'data.attributes.description' => 'sometimes|string',
        'data.attributes.status' => 'sometimes|string|in:A,C,H,X',
        // Default: nobody may change the author
        'data.relationships.user.data.id' => 'prohibited',
    ];

    // Only the broad ability lifts the restriction (managers)
    if ($this->user()->tokenCan(Abilities::UpdateProduct)) {
        $rules['data.relationships.user.data.id'] = 'sometimes|integer|exists:users,id';
    }

    return $rules;
    }
}
