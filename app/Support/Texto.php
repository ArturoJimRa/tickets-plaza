<?php

namespace App\Support;

class Texto
{
    /**
     * Convierte las URL de un texto en enlaces que se pueden pulsar.
     *
     * Primero escapa todo el HTML (para que nadie pueda inyectar código
     * en la descripción) y después convierte en <a> solo lo que parece
     * una URL http(s):// o www. Respeta los saltos de línea.
     */
    public static function enlazar(?string $texto): string
    {
        if ($texto === null || $texto === '') {
            return '';
        }

        $seguro = e($texto);

        $conEnlaces = preg_replace_callback(
            '~(?:https?://|www\.)[^\s<]+~i',
            function ($m) {
                $url = $m[0];
                $sobrante = '';

                // No incluir comillas escapadas que vengan pegadas a la URL
                foreach (['&quot;', '&#039;', '&lt;', '&gt;'] as $corte) {
                    $pos = stripos($url, $corte);
                    if ($pos !== false) {
                        $sobrante = substr($url, $pos) . $sobrante;
                        $url = substr($url, 0, $pos);
                    }
                }

                // Quitar puntuación final: "ver https://sitio.com." -> sin el punto
                while ($url !== '' && preg_match('~[.,;:!?)\]]$~', $url)) {
                    $sobrante = substr($url, -1) . $sobrante;
                    $url = substr($url, 0, -1);
                }

                if ($url === '' || preg_match('~^(https?://|www\.)$~i', $url)) {
                    return $m[0];
                }

                $href = preg_match('~^https?://~i', $url) ? $url : 'https://' . $url;

                return '<a href="' . $href . '" target="_blank" rel="noopener noreferrer nofollow" '
                    . 'style="word-break: break-all;">' . $url . '</a>' . $sobrante;
            },
            $seguro
        );

        return nl2br($conEnlaces);
    }
}
