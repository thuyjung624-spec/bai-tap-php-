<?php
require_once 'core/session_handler.php';

session_handler::startSession();

if (session_handler::checkAuthentication()) {
    header('Location: home.php');
    exit();
} else {
    header('Location: login.php');
    exit();
}

