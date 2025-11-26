<?php
require_once __DIR__ . '/init.php';
session_destroy();
session_start();
flash('success', 'Você saiu da sua conta.');
redirect('index.php');
