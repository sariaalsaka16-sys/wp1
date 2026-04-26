<?php
require_once __DIR__ . '/includes/bootstrap.php';
logout_user();
flash('success', 'تم تسجيل الخروج بنجاح.');
redirect('login.php');
