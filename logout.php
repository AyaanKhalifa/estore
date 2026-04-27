<?php
include 'config.php';
session_destroy();
redirect('index.php', 'You have been logged out.', 'success');
?>