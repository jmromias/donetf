<?php
require_once dirname(__DIR__, 2) . '/core/bootstrap.php';
auth_logout();
echo '<span id="idLogoutStatus">OK</span>';

