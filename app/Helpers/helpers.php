<?php

if (!function_exists('format_reporting_time')) {
    /**
     * Formats reporting time to always show "Hrs" and never "hours".
     *
     * @param string|null $time
     * @param string $fallback
     * @return string
     */
    function format_reporting_time(?string $time, string $fallback = 'N/A'): string
    {
        if (empty($time) || trim($time) === '' || strcasecmp(trim($time), 'n/a') === 0) {
            return $fallback;
        }

        $formatted = trim($time);

        // Normalize variations of "24 hours", "24 HOURS", "With in 24 Hrs", "within 24 hours", "24 Hrs." to "24 Hrs"
        if (preg_match('/^(?:with\s*in\s*)?(\d+)\s*(?:hours?|hrs?\.?)$/i', $formatted, $matches)) {
            return $matches[1] . ' Hrs';
        }

        // Replace any remaining "hours", "hour", "HOURS", "HOUR", "hrs.", "Hrs." with "Hrs"
        $formatted = preg_replace('/\bhours?\b/i', 'Hrs', $formatted);
        $formatted = preg_replace('/\bhrs?\./i', 'Hrs', $formatted);
        $formatted = preg_replace('/\bhrs\b/i', 'Hrs', $formatted);

        // Normalize multiple spaces
        $formatted = preg_replace('/\s+/', ' ', $formatted);

        return trim($formatted);
    }
}
