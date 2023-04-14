<?php

namespace Botble\Contact\Http\Requests;

use Botble\Support\Http\Requests\Request;

class ContactRequest extends Request
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function rules()
    {
        if (setting('enable_captcha') && is_plugin_active('captcha')) {
            return [
                'name'                 => 'required',
                'email'                => 'required|email',
                'content'              => 'required',
                'g-recaptcha-response' => 'required|captcha',
            ];
        }
        return [
            'name'    => 'required',
            'email'   => 'required|email',
            'content' => 'required',
        ];
    }

    /**
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'                 => 'Please complete name field',
            'email.required'                => 'Please complete email field',
            'email.email'                   => 'Please input correct email format',
            'content.required'              => 'Please complete request field',
            'g-recaptcha-response.required' => trans('plugins/contact::contact.g-recaptcha-response.required'),
            'g-recaptcha-response.captcha'  => trans('plugins/contact::contact.g-recaptcha-response.captcha'),
        ];
    }
}
