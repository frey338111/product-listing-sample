<?php

namespace App\GraphQL\Validators\Query;

use Illuminate\Validation\Rule;
use Nuwave\Lighthouse\Validation\Validator;

final class ProductsValidator extends Validator
{
    /**
     * Return the validation rules.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'categoryIds' => ['nullable', 'array', 'max:100'],
            'categoryIds.*' => [
                'integer',
                'min:1',
                'distinct',
                Rule::exists('hmh_category', 'category_id'),
            ],
            'first' => ['required', 'integer', 'size:9'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Return custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'categoryIds.array' => 'Category IDs must be provided as a list.',
            'categoryIds.max' => 'You may filter by no more than 100 categories at a time.',
            'categoryIds.*.distinct' => 'Category IDs must not contain duplicates.',
            'categoryIds.*.exists' => 'One or more selected categories do not exist.',
            'categoryIds.*.min' => 'Category IDs must be positive integers.',
            'first.size' => 'Books are paginated at exactly 9 per page.',
            'page.min' => 'Page must be a positive integer.',
        ];
    }

    /**
     * Return custom validation attributes.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'categoryIds' => 'category IDs',
            'categoryIds.*' => 'category ID',
            'first' => 'books per page',
            'page' => 'page',
        ];
    }
}
