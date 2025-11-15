<?php

function redirect(string $uri): void {
    header('Location: ' . $uri);
    exit;
}