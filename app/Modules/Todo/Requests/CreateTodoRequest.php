<?php

namespace App\Modules\Todo\Requests;
use Illuminate\Foundation\Http\FormRequest;

class CreateTodoRequest extends FormRequest
{
    /**
     * Determine if the Todo is authorized to make this request.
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
            'title' => 'string|required',
            'assignee' => 'string|nullable',
            'due_date' => 'date|required|after:now',
            'time_tracked' => 'integer|nullable',
            'status' => 'string|nullable|in:pending,open,in_progress,completed',
            'priority' => 'string|nullable|in:low,medium,high',
        ];
    }
}
