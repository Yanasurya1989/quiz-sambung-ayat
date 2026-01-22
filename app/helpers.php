<?php

if (!function_exists('renderAyatWithTajweed')) {
    function renderAyatWithTajweed($text, $rules, $surah = null, $ayat = null)
    {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

        foreach ($rules as $rule) {
            for ($i = $rule['start']; $i < $rule['end']; $i++) {
                if (isset($chars[$i])) {

                    $audioAttr = '';
                    if ($surah && $ayat) {
                        $audioAttr = ' data-audio="/audio/' . $surah . '/' . $ayat . '.mp3"';
                    }

                    $chars[$i] =
                        '<span class="tajweed ' . $rule['rule'] . '"' . $audioAttr . '>' .
                        $chars[$i] .
                        '</span>';
                }
            }
        }

        return implode('', $chars);
    }
}
