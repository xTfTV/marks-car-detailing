<?php

require_once 'authorization.php';

// Destroys the session when someone logs out and takes them back to the home page to create an account or log back in
session_destroy();
header('Location: index.php');
exit;