<?php
// lib/helpers.php

function h($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function validate_required($data, $fields) {
    $errors = [];
    foreach ($fields as $f) {
        if (!isset($data[$f]) || trim($data[$f]) === '') {
            $errors[$f] = ucfirst($f) . ' is required';
        }
    }
    return $errors;
}

function layout_header($title = '') {
    $t = $title ? h($title) . ' · ' : '';
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . $t . h(APP_NAME) . '</title>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">';
    echo '<link rel="stylesheet" href="assets/style.css">';
    echo '</head><body><main class="container">';
    echo '<nav><ul><li><strong>' . h(APP_NAME) . '</strong></li></ul><ul>';
    echo '<li><a href="index.php">Dashboard</a></li>';
    echo '<li><a href="products.php">Products</a></li>';
    echo '<li><a href="customers.php">Customers</a></li>';
    echo '<li><a href="orders.php">Orders</a></li>';
    echo '<li><a href="reports.php">Reports</a></li>';
    echo '</ul></nav>';
}

function layout_footer() { echo '</main></body></html>'; }

function money($n) { return number_format((float)$n, 2); }

