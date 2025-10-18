<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CBRequest extends FormRequest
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
            'title' => 'required|min:5|max:100|unique:blogs',
            'content' => 'nullable|min:10|max:255',
            'file' => 'nullable|file|mimes:jpg,png,jpeg,png,mp4,mp3,docx|max:5120',
            'category_id' => 'nullable|exists:category,id'
        ];
    }
}
