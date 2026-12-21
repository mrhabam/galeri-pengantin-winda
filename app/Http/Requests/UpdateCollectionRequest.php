<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-collections') ?? false;
    }

    public function rules(): array
    {
        $collection = $this->route('collection');
        $collectionId = is_object($collection) ? $collection->id : $collection;

        return [
            'code'            => [
                'required',
                'string',
                'max:50',
                Rule::unique('collections', 'code')->ignore($collectionId),
            ],
            'title'           => ['required', 'string', 'max:150'],
            'category'        => ['required', 'string', 'max:80'],
            'year'            => ['nullable', 'integer', 'min:1800', 'max:' . date('Y')],
            'location_origin' => ['nullable', 'string', 'max:120'],
            'description'     => ['required', 'string', 'min:10'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured'     => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return (new StoreCollectionRequest())->messages();
    }
}