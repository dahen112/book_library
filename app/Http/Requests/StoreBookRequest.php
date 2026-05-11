<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'string', 'max:100'],
            'isbn' => ['required', 'string', 'max:20', 'unique:books,isbn'],
            'description' => ['nullable', 'string', 'max:65535'],
        ];
    }
}
