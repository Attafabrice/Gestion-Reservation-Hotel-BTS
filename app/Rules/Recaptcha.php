<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Recaptcha implements ValidationRule
{
    /**
     * Règles à utiliser pour le champ 'g-recaptcha-response'.
     * Vide quand le reCAPTCHA est désactivé (RECAPTCHA_ENABLED=false), par exemple en local.
     */
    public static function rules(): array
    {
        return config('services.recaptcha.enabled') ? ['required', new self()] : [];
    }

    public static function messages(): array
    {
        return [
            'g-recaptcha-response.required' => 'Veuillez cocher la case « Je ne suis pas un robot ».',
        ];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.recaptcha.secret_key');

        if (!$secret) {
            Log::error('reCAPTCHA activé mais RECAPTCHA_SECRET_KEY est vide.');
            $fail('La vérification anti-robot est mal configurée.');
            return;
        }

        try {
            $reponse = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => $secret,
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA injoignable : ' . $e->getMessage());
            $fail('Vérification anti-robot indisponible, réessayez dans un instant.');
            return;
        }

        if (!$reponse->json('success')) {
            $fail('La vérification anti-robot a échoué, veuillez réessayer.');
        }
    }
}
