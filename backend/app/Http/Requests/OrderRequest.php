<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class OrderRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'idempotency_key' => 'required|string|min:1',
            'adventurer_id' => 'bail|required|integer:strict|min:1|max:9007199254740991',
            'item_id' => 'bail|required|integer:strict|min:1|max:9007199254740991',
            'quantity' => 'bail|required|integer:strict|min:1|max:9007199254740991',
        ];
    }

    /** @return array<array-key, mixed> */
    public function validationData(): array
    {
        // Берём только JSON и сохраняем значимые пробелы ключа до TrimStrings.
        $data = $this->isJson() ? json_decode($this->getContent(), true) : null;

        return is_array($data) ? $data : [];
    }
}
