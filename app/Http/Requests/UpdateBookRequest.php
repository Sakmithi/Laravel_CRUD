<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Using 'sometimes' allows for PATCH requests where only partial data is sent
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'author' => ['sometimes', 'required', 'string', 'max:255'],
            'isbn' => [
                'sometimes',
                'required',
                'string',
                'size:13',
                'regex:/^[0-9]+$/',
                // Ignore the current book's ID for the unique check
                Rule::unique('books')->ignore($this->book->id),
            ],
            'published_at' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_available' => ['boolean'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The book title is required.',
            'author.required' => 'The author name is required.',
            'isbn.required' => 'An ISBN number is required.',
            'isbn.size' => 'The ISBN must be exactly 13 digits.',
            'isbn.regex' => 'The ISBN must contain only numbers.',
            'isbn.unique' => 'This ISBN is already registered to another book.',
            'published_at.required' => 'The publication date is required.',
            'published_at.before_or_equal' => 'The publication date cannot be in the future.',
            'cover_image.image' => 'The cover must be a valid image file.',
            'cover_image.mimes' => 'The cover must be a file of type: jpg, jpeg, png.',
            'cover_image.max' => 'The cover image may not be greater than 2MB.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Only merge is_available if this is a form submission (not a partial API PATCH request)
        if ($this->has('is_available') || $this->has('_method')) {
            $this->merge([
                'is_available' => $this->has('is_available'),
            ]);
        }
    }
}
