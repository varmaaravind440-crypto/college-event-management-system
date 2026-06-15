<?php

session_start();

session_unset();
session_destroy();

header("Location: /college-event-management-system/frontend/role-selection.html");
exit();

?>