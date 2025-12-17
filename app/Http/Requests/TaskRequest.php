<?php

namespace App\Http\Requests;

use App\Traits\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    use ApiRequest;

    /**
     * @var string $route_parameter
     */
    protected static string $route_parameter = 'id';


    /**
     * @private array $rules
     * @return array
     */
    private function rulesList(): array
    {
        return [
            'index' => [
                'search' => 'nullable|string|max:255',
                'date_column' => 'nullable|string|in:created_at,updated_at',
                'date_from' => 'nullable|date',
                'date_to' => 'nullable|date|after_or_equal:date_from',
                'order_column' => 'nullable|string|in:title,status,created_at',
                'order_type' => 'nullable|in:asc,desc',
                'per_page' => 'nullable|integer|min:1|max:100',
            ],
            'store' => [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:pending,done,in_progress',
            ],
            'update' => [
                'id' => 'required|integer|exists:tasks,id',
                'title' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'status' => 'sometimes|in:pending,completed,in_progress',
            ],
            'show' => [
                'id' => 'required|integer|exists:tasks,id',
            ],
            'delete' => [
                'id' => 'required|integer|exists:tasks,id',
            ]
        ];
    }


    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return $this->rulesList()[$this->route()->getActionMethod()];
    }
}
