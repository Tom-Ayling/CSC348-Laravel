<?php

namespace App\Http\Requests;

use App\Models\Comment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Comment::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment_text' => ['required', 'string', 'min:2', 'max:2000'],
            'parent_id' => [
                'nullable',
                'integer',
                // limit comments to 3 levels
                Rule::exists('comments', 'id')
                    ->where('recipe_id', $this->route('recipe')->id)
                    ->withoutTrashed()
                    ->where(fn (Builder $query) => $query
                        ->whereNull('parent_id')
                        ->orWhereIn('parent_id', DB::table('comments')->whereNull('parent_id')->select('id'))),
            ],
        ];

    }

    public function messages(): array
    {
        return ['parent_id.exists' => "You can't reply to this comment."];
    }
}
