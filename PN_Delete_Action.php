<?php
	include 'Common.php';

	$EO = $_GET["EO"];
	$P = $_GET["P"];

	$SUBMITVARS = "EO=" . $EO . "&P=" . $P;

	if (isset($_POST["PN_ID"])) {

		$PN_ID = $_POST["PN_ID"];

		for ($i=0; $i<count($PN_ID); $i++) {

			PNDelete($PN_ID[$i]);
		}
	}

	header ("Location: EO_Update.php?" . $SUBMITVARS);
?>
