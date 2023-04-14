<?php

namespace Theme\Avstudio\Http\Requests;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Http\Requests\Request;
use Illuminate\Validation\Rule;

class QuoteRequest extends Request
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone'  => 'required|numeric',
            'attach'  => 'file|mimes:jpg,jpeg,png,pdf,psd,ai,indd,eps',
            'status'      => Rule::in(BaseStatusEnum::values()),
            "services" => "required|array|min:1",
            "receive" => "required|array|min:1"
        ];
    }

    public function messages()
    {
        return [
            'first_name' => 'Please complete First name.',
            'email' => 'Please complete Email.',
            'phone' => 'Please complete Phone.',
            'attach' => 'Please upload correct file format',
            "services.required" =>
            "You must choose at least 1 type of product or service",
            "receive.required" =>
            "Please choose at least 1 option",
        ];

    }
}
