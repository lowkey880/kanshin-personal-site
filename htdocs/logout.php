<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/lib/db.php';
require ROOT . '/lib/auth.php';
// Logout via POST + CSRF would be stricter, but a GET logout only ever ends the visitor's own
// session (no data changes), and SameSite=Strict stops cross-site triggering of anything harmful.
do_logout();
redirect('login.php');
