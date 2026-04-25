<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $imageRule = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'category_id'    => ['required', 'exists:categories,id'],
            'name'           => ['required', 'string', 'max:150'],
            'description'    => ['nullable', 'string', 'max:2000'],
            'price'          => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'image'          => [$imageRule, 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_available'   => ['sometimes', 'boolean'],
            'is_best_seller' => ['sometimes', 'boolean'],
            'is_new'         => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak ditemukan.',
            'name.required'        => 'Nama produk wajib diisi.',
            'name.max'             => 'Nama produk maksimal 150 karakter.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'stock.required'       => 'Stok wajib diisi.',
            'stock.min'            => 'Stok tidak boleh negatif.',
            'image.required'       => 'Gambar produk wajib diunggah.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Format gambar: JPEG, PNG, JPG, atau WebP.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_available'   => $this->boolean('is_available'),
            'is_best_seller' => $this->boolean('is_best_seller'),
            'is_new'         => $this->boolean('is_new'),
        ]);
    }
}