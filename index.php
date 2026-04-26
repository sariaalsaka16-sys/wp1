<?php
// نقطة الدخول: توجيه المستخدم حسب حالة تسجيل الدخول.
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('home.php');
}

redirect('login.php');
