<?php
// Proste ikony SVG (stroke = currentColor)
function icon(string $name): string {
    $p = [
        'plow'    => '<path d="M3 17h11M5 17V9h6l3 4v4M14 13h3l2-3"/><circle cx="7" cy="18.5" r="1.8"/><circle cx="13" cy="18.5" r="1.8"/><path d="M19 7l2 1-1 10-3 1"/>',
        'salt'    => '<path d="M6 4h12l-2 6H8L6 4z"/><path d="M8 10v3h8v-3"/><path d="M7 16v1M12 16v2M17 16v1M9.5 19v1M14.5 19v1M12 21v.5"/>',
        'truck'   => '<path d="M2 16V7h11v9M13 10h4l3 3v3h-7"/><circle cx="6" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/><path d="M4 4l2 1 2-1 2 1 2-1"/>',
        'broom'   => '<path d="M4 19c2-1 5-1 8 0 3 1 6 1 8 0"/><path d="M6 15h12l1 4H5l1-4z"/><path d="M12 15V3"/><path d="M8 19l1-4M12 19v-4M16 19l-1-4"/>',
        'factory' => '<path d="M3 21V10l5 3V10l5 3V10l5 3V4h3v17H3z"/><path d="M7 17h2M11 17h2M15 17h2"/>',
        'grass'   => '<path d="M3 20h18"/><path d="M6 20c0-4-2-7-3-8M9 20c0-5 1-9 3-11M13 20c0-4 2-8 5-10M17 20c0-3 1-5 3-6"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'pin'     => '<path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'snow'    => '<path d="M12 2v20M3.3 7l17.4 10M3.3 17L20.7 7"/><path d="M9.5 4L12 6.5 14.5 4M9.5 20l2.5-2.5 2.5 2.5"/>',
        'doc'     => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
        'tractor' => '<circle cx="7" cy="16" r="4"/><circle cx="18" cy="17.5" r="2.5"/><path d="M7 12V6h6l1 6M13 12h6l1 3"/><path d="M15 9V5"/>',
    ];
    $path = $p[$name] ?? '';
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}
