<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class GenericLoginRequest extends FormRequest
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
      'domain'    => 'required|string|regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/',
      'email'     => 'required|email',
      'otp'       => 'nullable',
    ];
  }

  public function messages(): array
  {
    return [
      'domain.regex' => 'The subdomain format is invalid. Only input "mycompany" of "https://mycompany.worklyos.com"',
    ];
  }
}
