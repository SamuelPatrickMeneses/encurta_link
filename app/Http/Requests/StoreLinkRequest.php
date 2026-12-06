<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\ViewErrorBag;

final class StoreLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:65535', 'url:http,https'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->hasHeader('HX-Request')) {
            $errors = (new ViewErrorBag())->put('default', $validator->errors());

            throw new HttpResponseException(
                response()
                    ->view('links._form', ['errors' => $errors])
                    ->withHeaders([
                        'HX-Retarget' => '#create-link-form',
                        'HX-Reswap' => 'outerHTML',
                    ])
            );
        }

        parent::failedValidation($validator);
    }
}
