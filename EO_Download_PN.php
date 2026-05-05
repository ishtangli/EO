<?php
	include 'Common.php';

	$MNU = (isset($_GET["MNU"])) ? trim($_GET["MNU"]) : "ALL";
	$MOD = (isset($_GET["MOD"])) ? trim($_GET["MOD"]) : "ALL";
	$ATA = (isset($_GET["ATA"])) ? trim($_GET["ATA"]) : "ALL";
	$STA = (isset($_GET["STA"])) ? trim($_GET["STA"]) : "ALL";
	$CLS = (isset($_GET["CLS"])) ? trim($_GET["CLS"]) : "ALL";
	$REP = (isset($_GET["REP"])) ? trim($_GET["REP"]) : "ALL";
	$PRT = (isset($_GET["PRT"])) ? trim($_GET["PRT"]) : "ALL";
	$TST = (isset($_GET["TST"])) ? trim($_GET["TST"]) : "ALL";
	$STT = (isset($_GET["STT"])) ? trim($_GET["STT"]) : "";
	$END = (isset($_GET["END"])) ? trim($_GET["END"]) : "";

	$XML = "Mfr,Model,ATA,EO,Filename,EO Date,Target Date,Review Date,Reviewed By,Classification,Repair Op,Parts Req,Industry Support,Status,Trax Status,PN,Desc,Category,AR,Required,Available,On-Order,Qty Below Req\n";
	$file ="EO_Status_With_PN_Report_" . date("Y-m-d"). ".csv";

	ConnectDB_ODBC($link);

	$result = GetEOwithPNs($MNU, $MOD, $ATA, $STA, $CLS, $REP, $PRT, $TST, $STT, $END, $link);

	while (odbc_fetch_row($result)) {

		$EO_TARGET_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE")));
		$EO_REV_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_REV_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_REV_DATE")));
		$EO_NOPARTS = odbc_result($result,"EO_NOPARTS") == 1 ? "Yes" : "No";
		$EO_SUPPORT = odbc_result($result,"EO_SUPPORT") == 1 ? "Yes" : "No";
		$PND_AR = odbc_result($result,"PND_AR") == 1 ? "Yes" : "No";
		$BELOW = odbc_result($result,"PND_AVL") < odbc_result($result,"PND_QTY") ? "Yes":"No";

		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_MANUFACTURER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_MODEL")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_ATA")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_EO")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_FILE")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", date("Y-m-d", strtotime(odbc_result($result,"EO_CREATE_DATE")))) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_TARGET_DATE) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_REV_DATE) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_REVIEWER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_CLASSIFICATION")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_REPAIROP")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_NOPARTS) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_SUPPORT) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_STATUS")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_TRAX_STATUS")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_PN")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_DESCRIPTION")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_CATEGORY")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $PND_AR) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_QTY")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_AVL")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_ON_ORDER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $BELOW ) . "\"\n";
	}

	CloseDB_ODBC($link);

	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=\"$file\"");
	header("Content-Transfer-Encoding: binary");

	if(strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE')) {
		    header('Cache-Control: public');
	}

	echo $XML;
	exit;
?>