<?php

namespace App\Support;

/**
 * Normaliza teléfonos chilenos para enlaces tel: y WhatsApp.
 */
class Telefono
{
    /** Solo dígitos, con código de país 56 cuando se puede deducir. Null si no hay número. */
    public static function internacional(?string $telefono): ?string
    {
        $digitos = preg_replace('/\D+/', '', (string) $telefono);
        if ($digitos === '') {
            return null;
        }
        if (str_starts_with($digitos, '56')) {
            return $digitos;
        }
        if (strlen($digitos) === 9) {          // 9XXXXXXXX (celular) o fijo con código de área
            return '56' . $digitos;
        }
        if (strlen($digitos) === 8) {          // XXXXXXXX: celular antiguo sin el 9
            return '569' . $digitos;
        }

        return $digitos;
    }

    public static function whatsapp(?string $telefono): ?string
    {
        $n = self::internacional($telefono);

        return $n ? 'https://wa.me/' . $n : null;
    }

    public static function tel(?string $telefono): ?string
    {
        $n = self::internacional($telefono);

        return $n ? 'tel:+' . $n : null;
    }
}
