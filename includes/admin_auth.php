<?php
session_start();

function isAdminLoggedIn()
{
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

function requireAdminAuth()
{
    if (!isAdminLoggedIn()) {
        header('Location: index.php?p=admin-login');
        exit;
    }
}

function adminLogout()
{
    session_destroy();
    header('Location: index.php?p=admin-login');
    exit;
}
