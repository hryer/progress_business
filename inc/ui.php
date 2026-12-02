<?php
/* Small UI components shared by the public site and the admin panel. */
include_once __DIR__ . '/icons.php';

if (!function_exists('pagination')) {
/** Numbered pagination with previous/next. $make(int $page) returns the href. */
function pagination(int $current, int $total, callable $make, string $label = 'Pagination'): void
{
    if ($total <= 1) {
        return;
    }
    echo '<nav class="pagination" aria-label="' . e($label) . '">';
    if ($current > 1) {
        echo '<a href="' . e($make($current - 1)) . '" rel="prev">' . icon('chevron-left') . '<span class="visually-hidden">Previous page</span></a>';
    } else {
        echo '<span class="is-disabled" aria-hidden="true">' . icon('chevron-left') . '</span>';
    }
    for ($i = 1; $i <= $total; $i++) {
        if ($i === $current) {
            echo '<span aria-current="page">' . $i . '</span>';
        } else {
            echo '<a href="' . e($make($i)) . '"><span class="visually-hidden">Page </span>' . $i . '</a>';
        }
    }
    if ($current < $total) {
        echo '<a href="' . e($make($current + 1)) . '" rel="next">' . icon('chevron-right') . '<span class="visually-hidden">Next page</span></a>';
    } else {
        echo '<span class="is-disabled" aria-hidden="true">' . icon('chevron-right') . '</span>';
    }
    echo '</nav>';
}

function empty_state(string $title, string $text, string $iconName = 'search', string $actionHref = '', string $actionLabel = '', string $tag = 'h2'): void
{
    echo '<div class="empty"><span class="empty-icon">' . icon($iconName) . '</span>';
    echo "<$tag>" . e($title) . "</$tag><p>" . e($text) . '</p>';
    if ($actionHref !== '') {
        echo '<a class="btn btn-primary" href="' . e($actionHref) . '">' . e($actionLabel) . '</a>';
    }
    echo '</div>';
}

function alert(string $type, string $message): void
{
    $ico = ['error' => 'alert', 'success' => 'check', 'info' => 'info', 'warning' => 'alert'][$type] ?? 'info';
    $role = $type === 'error' ? 'alert' : 'status';
    echo '<div class="alert alert-' . e($type) . '" role="' . $role . '">' . icon($ico) . '<p>' . e($message) . '</p></div>';
}
}
