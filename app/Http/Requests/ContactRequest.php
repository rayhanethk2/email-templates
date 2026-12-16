<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public const TYPES = [
        'rappel' => 'Être rappelé rapidement',
        'devis' => 'Demander un devis',
        'urgence' => 'Urgence en cours',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s().\/-]{6,24}$/'],
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'service' => ['nullable', Rule::in(array_keys(config('services_data.services')))],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
            // Champ piège : laissé vide par les humains, rempli par les robots.
            'website' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Indiquez le type de demande.',
            'type.in' => 'Le type de demande choisi n’est pas valide.',
            'name.required' => 'Indiquez votre nom.',
            'name.min' => 'Votre nom doit contenir au moins :min caractères.',
            'name.max' => 'Votre nom est trop long.',
            'phone.required' => 'Indiquez un numéro de téléphone pour que nous puissions vous rappeler.',
            'phone.regex' => 'Ce numéro de téléphone ne semble pas valide (ex. : +32 400 00 00 00).',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'service.in' => 'Le service choisi n’est pas valide.',
            'message.max' => 'Votre message est trop long (2000 caractères maximum).',
            'consent.accepted' => 'Merci d’accepter d’être recontacté pour traiter votre demande.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#formulaire';
    }

    public function isSpam(): bool
    {
        return $this->filled('website');
    }
}
