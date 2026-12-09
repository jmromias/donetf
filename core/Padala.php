<?php
/**
 * Donetf Padala Helper
 * Preserves the signature pipe-delimited `Padala` transport from jtcdi,
 * while also supporting JSON payloads seamlessly.
 */

if (!function_exists('padala_raw')) {
    function padala_raw(): string
    {
        return (string)($_REQUEST['Padala'] ?? '');
    }
}

if (!function_exists('padala_parts')) {
    /**
     * Split `Padala` by `|` and pad up to $minLength elements cleanly.
     */
    function padala_parts(int $minLength = 0, ?string $raw = null): array
    {
        $rawStr = $raw ?? padala_raw();
        $parts = $rawStr === '' ? [] : explode('|', $rawStr);
        $parts = array_map('trim', $parts);

        while (count($parts) < $minLength) {
            $parts[] = '';
        }

        return $parts;
    }
}

if (!function_exists('padala_json')) {
    /**
     * Decode `Padala` if it was sent as a JSON string.
     */
    function padala_json(?string $raw = null): array
    {
        $rawStr = trim($raw ?? padala_raw());
        if ($rawStr === '' || ($rawStr[0] !== '{' && $rawStr[0] !== '[')) {
            return [];
        }
        $decoded = json_decode($rawStr, true);
        return is_array($decoded) ? $decoded : [];
    }
}

