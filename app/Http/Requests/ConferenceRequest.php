<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ConferenceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'location'=>'required|string',
            'start_date'=>'required|date',
            'start_time'=>'required',
            'end_date'=>'required|date',
            'end_time'=>'required',
        ];
    }

    public function after(): array {

        return [
            function (Validator $validator) {
                $start = $this->start_date . ' ' . $this->start_time;
                $end = $this->end_date . ' ' . $this->end_time;

                if ($end <= $start) {
                    $validator->errors()->add(
                        'end_date',
                        'The end date must be after the start date.'
                    );
                }
            }
        ];
    }
}
