<?php
	include 'Common.php';

	$EO_ID = $_GET["EO"];
	$EO_NOTOOLS = $_POST["EO_NOTOOLS"];
	$EO_MMT_STATUS = $_POST["EO_MMT_STATUS"];

	$STATUS = GetEOToolsStatus($EO_ID);

	if ($STATUS == "NEW" && $EO_MMT_STATUS == "REVIEWED") {

		$EO_MMT_REVIEWER = $_SESSION["USER_ID"];
		$EO_MMT_REVIEW_DATE = date("Y-m-d");

		EOUpdateToolsStatus($EO_ID, $EO_MMT_REVIEWER, $EO_MMT_REVIEW_DATE);
	}

	EOUpdateTools($EO_ID, $EO_NOTOOLS, $EO_MMT_STATUS);

	//$SUBMITVARS = "EO=" . $EO_ID . "&P=" . $_GET["P"];

	//header ("Location: EO_Update.php?" . $SUBMITVARS);
?>
<script type="text/javascript">
	window.opener.document.location.reload(true);
	window.close();
</script>