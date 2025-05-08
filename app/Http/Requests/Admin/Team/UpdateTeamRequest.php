<?php

namespace App\Http\Requests\Admin\Team;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamRequest extends FormRequest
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
            'team_name' => 'required|string',
            'team_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'team_email' => 'required|string|email',
            'team_contact' => 'required|string',
            'team_instance' => 'in:YES,NO',
            'team_instance_name' => 'nullable|string',
            'team_final_status' => 'required|in:Penyisihan,Semi Final,Final,Menang,Kalah',
            'team_invoice_status' => 'required|in:decline,pending,accept',
        ];
    }
}
