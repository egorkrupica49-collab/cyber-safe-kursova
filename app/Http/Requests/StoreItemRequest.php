<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(array_keys(Item::STATUSES))],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» є обов’язковим.',
            'string' => 'Поле «:attribute» має бути текстом.',
            'integer' => 'Поле «:attribute» має бути цілим числом.',
            'date' => 'Поле «:attribute» має містити коректну дату.',
            'title.min' => 'Назва повинна містити щонайменше :min символів.',
            'title.max' => 'Назва не може перевищувати :max символів.',
            'description.min' => 'Опис повинен містити щонайменше :min символів.',
            'description.max' => 'Опис не може перевищувати :max символів.',
            'category_id.exists' => 'Обрана категорія не існує.',
            'starts_at.after' => 'Дата початку повинна бути в майбутньому.',
            'ends_at.after' => 'Дата завершення повинна бути пізніше дати початку.',
            'capacity.min' => 'Кількість місць повинна бути не меншою за :min.',
            'capacity.max' => 'Кількість місць не може перевищувати :max.',
            'image.image' => 'Файл повинен бути зображенням.',
            'image.mimes' => 'Допустимі формати зображення: JPEG, PNG, WebP.',
            'image.max' => 'Розмір зображення не може перевищувати 2 МБ.',
            'status.in' => 'Обрано недопустимий статус.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Назва',
            'description' => 'Опис',
            'category_id' => 'Категорія',
            'starts_at' => 'Дата початку',
            'ends_at' => 'Дата завершення',
            'capacity' => 'Кількість місць',
            'image' => 'Зображення',
            'status' => 'Статус',
        ];
    }
}
