<?php
require_once __DIR__ . '/includes/auth_functions.php';

// Если пользователь авторизован, перенаправляем на dashboard
if (isLoggedIn()) {
    redirect(getDashboardUrl());
}

// Если не авторизован, перенаправляем на страницу входа
redirect('login.php');

