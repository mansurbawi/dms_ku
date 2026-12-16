<?php

namespace App\Http\Requests;

use App\Enums\DocumentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'document_date' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'classification_id' => ['nullable', 'exists:classifications,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'folder_id' => ['nullable', 'exists:folders,id'],
            'status' => ['required', Rule::enum(DocumentStatus::class)],
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip'],
        ];
    }
}
