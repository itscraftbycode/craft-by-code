<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiCreateTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public const ALLOWED_ABILITIES = [
        '*',
        'services.read',
        'projects.read',
        'dashboard.view',
        'content.manage',
        'inquiries.view',
        'inquiries.read',
        'inquiries.manage',
        'agreements.view',
        'agreements.manage',
        'settings.manage',
        'security.view',
        'security.manage',
        'backups.manage',
        'users.manage',
        'api.tokens.manage',
    ];

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'abilities' => 'nullable|array|max:20',
            'abilities.*' => 'required|string|in:' . implode(',', self::ALLOWED_ABILITIES),
            'expires_in_days' => 'nullable|integer|min:1|max:365',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'code' => 'VALIDATION_FAILED',
            'message' => 'The token creation parameters failed validation.',
            'errors' => $validator->errors(),
        ], 422));
    }
}

