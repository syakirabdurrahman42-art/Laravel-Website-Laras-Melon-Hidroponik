<?php

function angka($nilai, int $desimal = 1): string
{
    $s = number_format((float) $nilai, $desimal, ',', '.');

    return $desimal > 0 && str_contains($s, ',') ? rtrim(rtrim($s, '0'), ',') : $s;
}

function rupiah($angka): string
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

function inisial(string $nama): string
{
    $kata = preg_split('/\s+/', trim($nama));

    return mb_strtoupper(count($kata) >= 2 ? mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1) : mb_substr($nama, 0, 2));
}
