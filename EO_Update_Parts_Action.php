<?php
	include 'Common.php';

	$EO_ID = $_GET["EO"];
	$EO_TARGET_DATE = $_POST["EO_TARGET_DATE"] == "" ? "1970-01-01" : $_POST["EO_TARGET_DATE"];
	$EO_CLASSIFICATION = $_POST["CLS"];
	$EO_REPAIROP = $_POST["REP"];
	$EO_NOPARTS = $_POST["EO_NOPARTS"];
	$EO_SUPPORT = $_POST["EO_SUPPORT"];
	$EO_PB_STATUS = $_POST["EO_PB_STATUS"];
	$EO_MODIFIED_DATE = date("Y-m-d");

	$STATUS = GetEOPartsStatus($EO_ID);

	if ($STATUS == "NEW" && $EO_PB_STATUS == "REVIEWED") {

		$EO_PB_REVIEWER = $_SESSION["USER_ID"];
		$EO_PB_REVIEW_DATE = date("Y-m-d");

		EOUpdatePartsStatus($EO_ID, $EO_PB_REVIEWER, $EO_PB_REVIEW_DATE);
	}

	EOUpdateParts($EO_ID, $EO_TARGET_DATE, $EO_CLASSIFICATION, $EO_REPAIROP, $EO_SUPPORT, $EO_MODIFIED_DATE, $EO_NOPARTS, $EO_PB_STATUS);

	//$SUBMITVARS = "EO=" . $EO_ID . "&P=" . $_GET["P"];

	//header ("Location: EO_Update.php?" . $SUBMITVARS);
?>
<script type="text/javascript">
	window.opener.document.location.reload(true);
	window.close();
</script>