<?php

function e($valeur)
{
    if ($valeur === null) {
        $valeur = '';
    }

    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function rediriger($url)
{
    header('Location: ' . $url);
    exit;
}

function estPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
