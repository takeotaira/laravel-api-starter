<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => '担当者IDは必須です。',
            'user_id.integer' => '担当者IDは整数で指定してください。',
            'user_id.exists' => '指定された担当者は存在しません。',
            'title.required' => 'タスク名は必須です。',
            'title.string' => 'タスク名は文字列で入力してください。',
            'title.max' => 'タスク名は255文字以内で入力してください。',
            'description.string' => '説明は文字列で入力してください。',
            'status.required' => 'ステータスは必須です。',
            'status.in' => 'ステータスには pending、in_progress、completed のいずれかを指定してください。',
            'due_date.date' => '期限は有効な日付形式で入力してください。',
        ];
    }
}