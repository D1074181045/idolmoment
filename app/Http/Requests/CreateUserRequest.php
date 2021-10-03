<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //
            'username' => ['required', 'string', 'min:5', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'max:32', 'confirmed'],
            'captcha' => ['required']
        ];
    }

    public function messages()
    {
        return [
            //
            'username.required' => '使用者名稱為必填',
            'password.required' => '密碼為必填',
            'captcha.required' => '驗證碼為空',
            'username.min' => '使用者名稱必須介於5~15字元之間',
            'password.min' => '密碼必須介於8~32字元之間',
            'username.max' => '使用者名稱必須介於5~15字元之間',
            'password.max' => '密碼必須介於8~32字元之間',
            'password.confirmed' => '二次密碼需相同',
        ];
    }
}
