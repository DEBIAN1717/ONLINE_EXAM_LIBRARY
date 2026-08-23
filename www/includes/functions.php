<?php

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function validateAdminId(string $id): bool {
    // Format: M-xxxx-xxxx-M-xxxx-xxxx-M  (M=letter, x=digit)
    return (bool) preg_match('/^[A-Za-z]-\d{4}-\d{4}-[A-Za-z]-\d{4}-\d{4}-[A-Za-z]$/', $id);
}

function formatBytes(int $bytes): string {
    if ($bytes >= 1_073_741_824) return round($bytes / 1_073_741_824, 2) . ' GB';
    if ($bytes >= 1_048_576)     return round($bytes / 1_048_576,     2) . ' MB';
    if ($bytes >= 1_024)         return round($bytes / 1_024,         2) . ' KB';
    return $bytes . ' B';
}

function examTypeLabel(string $type): string {
    return match ($type) {
        'necta'  => 'NECTA',
        'mock'   => 'Mock',
        'normal' => 'Normal',
        default  => ucfirst($type),
    };
}

function examTypeBadgeClass(string $type): string {
    return match ($type) {
        'necta'  => 'badge-necta',
        'mock'   => 'badge-mock',
        'normal' => 'badge-normal',
        default  => 'badge-normal',
    };
}

function clientIp(): string {
    $keys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($keys as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = explode(',', $_SERVER[$k])[0];
            $ip = trim($ip);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return '0.0.0.0';
}

function safeFilename(string $name): string {
    $name = preg_replace('/[^A-Za-z0-9.\-_]/', '_', $name);
    return preg_replace('/_+/', '_', $name);
}

function yearOptions(int $min, int $max, string|int $selected = ''): string {
    $html = '<option value="">-- Year --</option>';
    for ($y = $max; $y >= $min; $y--) {
        $sel = ((string)$y === (string)$selected) ? ' selected' : '';
        $html .= "<option value=\"$y\"$sel>$y</option>";
    }
    return $html;
}

function formOptions(string|int $selected = ''): string {
    $html = '<option value="">-- Form --</option>';
    for ($f = 1; $f <= 6; $f++) {
        $sel = ((string)$f === (string)$selected) ? ' selected' : '';
        $html .= "<option value=\"$f\"$sel>Form $f</option>";
    }
    return $html;
}

function typeOptions(string $selected = ''): string {
    $types = ['necta' => 'NECTA', 'mock' => 'Mock Exam', 'normal' => 'Normal Exam'];
    $html  = '<option value="">-- Exam Type --</option>';
    foreach ($types as $val => $label) {
        $sel   = ($val === $selected) ? ' selected' : '';
        $html .= "<option value=\"$val\"$sel>$label</option>";
    }
    return $html;
}
