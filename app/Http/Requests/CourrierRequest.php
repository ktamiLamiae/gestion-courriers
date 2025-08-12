<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourrierRequest extends FormRequest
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
        $courrierId = $this->route('courrier') ? $this->route('courrier')->id : null;

        return [
            'type' => 'required|in:entrant,sortant',
            'expediteur_id' => 'required_if:type,entrant|exists:users,id',
            'destinataire_id' => 'required_if:type,sortant|exists:users,id',
            'statut_id' => 'required|exists:statuses,id',
            'department_id' => 'required|exists:departments,id',
            'nature' => 'required|string',
            'reference_number' => 'required|unique:courriers,reference_number,' . ($courrierId ?: 'NULL'),
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'nullable|date',
            'date_reception' => 'nullable|date',
            'date_envoi' => 'nullable|date',
            'file' => 'nullable|file|mimes:doc,docx,pdf|max:10240',
            'commentaire' => 'nullable|string',
        ];
    }
}
