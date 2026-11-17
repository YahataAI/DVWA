<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	if (!in_array($_GET['redirect'], array("info.php?id=1", "info.php?id=2"), true)) {
		http_response_code (400);
		exit;
	}
	header ("location: " . $_GET['redirect']);
	exit;
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
