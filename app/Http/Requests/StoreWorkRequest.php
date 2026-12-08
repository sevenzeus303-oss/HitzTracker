<?php

namespace App\Http\Requests;

use App\Enums\WorkType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWorkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isMahasiswa() === true && $this->user()->student !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $studentId = $this->user()?->student?->id;

        return [
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::enum(WorkType::class)],
            'platform' => ['required', 'string', 'max:50'],
            'url' => [
                'required',
                'url:http,https',
                'max:500',
                Rule::unique('works', 'url')->where('student_id', $studentId),
            ],
            'published_at' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul karya wajib diisi.',
            'type.required' => 'Jenis karya wajib dipilih.',
            'platform.required' => 'Platform wajib diisi.',
            'url.required' => 'Link karya wajib diisi.',
            'url.url' => 'Link karya harus berupa URL yang valid (diawali http:// atau https://).',
            'url.unique' => 'Link ini sudah pernah kamu input.',
            'published_at.required' => 'Tanggal terbit wajib diisi.',
            'published_at.before_or_equal' => 'Tanggal terbit tidak boleh melebihi hari ini.',
        ];
    }
}
