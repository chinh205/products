<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->ajax() || $this->wantsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422)
            );
        }

        parent::failedValidation($validator);
    }

    public function rules()
    {
        $id = $this->route('category') ? $this->route('category')->id : null;

        return [
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100', // Theo schema database là VARCHAR(100)
                'unique:categories,name,' . $id,
            ],
            'icon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:2048', // 2MB
            ],
            'ordinal' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages()
    {
        return [
            'parent_id.exists' => 'Danh mục cha không hợp lệ.',
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.unique' => 'Tên danh mục đã tồn tại.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'icon.image' => 'Icon phải là file ảnh.',
            'icon.mimes' => 'Icon phải là định dạng: jpg, jpeg, png, webp, svg.',
            'icon.max' => 'Icon không được vượt quá 2MB.',
            'ordinal.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'ordinal.integer' => 'Thứ tự hiển thị phải là số.',
            'is_active.required' => 'Vui lòng chọn trạng thái.',
            'is_active.boolean' => 'Trạng thái không hợp lệ.',
        ];
    }
}
