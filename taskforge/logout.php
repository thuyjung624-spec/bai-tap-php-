<?php
require_once 'core/session_handler.php';

session_handler::endSession();
header('Location: login.php');
exit();

