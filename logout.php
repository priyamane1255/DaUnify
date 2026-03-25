<?php
session_start();      // 1. Session ko pehle start karein
session_unset();      // 2. Saare variables ko khali karein
session_destroy();    // 3. Session ko destroy karein

// 4. Login page par redirect karein
header("Location: login.php");
exit();
?>