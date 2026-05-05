<?php
	include 'Common.php';

	$EO = $_GET["EO"];
	$P = $_GET["P"];
	$T = $_GET["T"];

	$SUBMITVARS = "EO=" . $EO . "&P=" . $P;

	if (isset($_POST["PN"])) {

		$PN = $_POST["PN"];
		$QTY = $_POST["QTY"];
		$AR = $_POST["AR"];

		for ($i=0; $i<count($PN); $i++) {

			if ($PN[$i] != "") {

				PNInsert($EO, strtoupper($PN[$i]), $QTY[$i], $AR[$i], $T);
			}
		}
	}

	header ("Location: EO_Update.php?" . $SUBMITVARS);
?>
