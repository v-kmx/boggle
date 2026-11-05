<?php
require __DIR__.'/../includes/init.php';

if (is_logged_in()) {
    redirect('/main.php');
}