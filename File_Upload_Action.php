<?php
	include 'Common.php';

	$MNU = $_GET["MNU"];
	$MOD = $_GET["MOD"];
	$ATA = $_GET["ATA"];
	$FIL = $_GET["FIL"];

	if (is_dir('Docs/' . $FIL) == false) mkdir('Docs/' . $FIL);

	$uploaddir = 'Docs/' . $FIL . '/';
	$uploadname = "(" . date("Y-m-d-H-i-s") . ")_" . basename($_FILES['FIL_LOCATION']['name']);
	$uploadfile = $uploaddir . $uploadname;

	$FIL_EO = $FIL;
	$FIL_DESC = $_POST["FIL_DESC"];
	$FIL_LOCATION = $uploadname;
	$FIL_USER = $_SESSION["USER_ID"];

	$FIL_ID = FileInsert($FIL_EO, $FIL_DESC, $FIL_LOCATION, $FIL_USER);

	if (move_uploaded_file($_FILES['FIL_LOCATION']['tmp_name'], $uploadfile)) {

		header ("Location: EO_Update.php?MNU=" . $MNU . "&MOD=" . $MOD . "&ATA=" . $ATA . "&FIL=" . $FIL . "&R=1");

	}
	else {

		FileDelete($FIL_ID);

		echo "Unable to upload file. Please try again later.";

	}
?> 