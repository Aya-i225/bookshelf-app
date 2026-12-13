<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'digits:13', 'unique:books,isbn'],
            'published_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:2048'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'genres' => ['required', 'array', 'min:1'],
            'genres.*' => ['required', 'integer', 'distinct', 'exists:genres,id'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルを入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'author.required' => '著者を入力してください。',
            'author.max' => '著者は255文字以内で入力してください。',
            'isbn.required' => 'ISBN-13を入力してください。',
            'isbn.digits' => 'ISBN-13は13桁の数字で入力してください。',
            'isbn.unique' => 'そのISBNはすでに登録されています。',
            'published_date.required' => '出版日を入力してください。',
            'published_date.date' => '出版日を正しい日付で入力してください。',
            'description.max' => '説明は2048文字以内で入力してください。',
            'image_url.url' => '書籍の表紙画像のURLを入力してください。',
            'image_url.max' => '画像URLは2048文字以内で入力してください。',
            'genres.required' => 'ジャンルを1つ以上選択してください。',
            'genres.*.exists' => '選択されたジャンルは存在しません。',
        ];
    }
}
