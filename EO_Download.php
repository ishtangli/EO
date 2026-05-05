<?php
	include 'Common.php';

	/*$MNU = (isset($_GET["MNU"])) ? trim($_GET["MNU"]) : "ALL";
	$MOD = (isset($_GET["MOD"])) ? trim($_GET["MOD"]) : "ALL";
	$ATA = (isset($_GET["ATA"])) ? trim($_GET["ATA"]) : "ALL";
	$STA = (isset($_GET["STA"])) ? trim($_GET["STA"]) : "ALL";
	$CLS = (isset($_GET["CLS"])) ? trim($_GET["CLS"]) : "ALL";
	$REP = (isset($_GET["REP"])) ? trim($_GET["REP"]) : "ALL";
	$PRT = (isset($_GET["PRT"])) ? trim($_GET["PRT"]) : "ALL";
	$TST = (isset($_GET["TST"])) ? trim($_GET["TST"]) : "ALL";
	$STT = (isset($_GET["STT"])) ? trim($_GET["STT"]) : "";
	$END = (isset($_GET["END"])) ? trim($_GET["END"]) : "";*/

	$XML = "Category,AC Type/PN,EO,Revision,EO Create Date,EO Insert Date,EO Target Date,Classification,Repair Op,Parts Req,Tools Req,PB Status,PB Reviewer,PB Review Date,MMT Status,MMT Reviewer,MMT Review Date,TRAX Status,PN Type,PN,Desc,Category,AR,Required,Available,On-Order,Qty Below Req\n";
	$file ="EO_Status_Report_" . date("Y-m-d"). ".csv";

	ConnectDB_ODBC($link);

	$result = GetEODownload($link);

	while (odbc_fetch_row($result)) {

		$EO_TARGET_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE")));
		$EO_PB_REVIEW_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE")));
		$EO_MMT_REVIEW_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_MMT_REVIEW_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_MMT_REVIEW_DATE")));
		$EO_NOPARTS = odbc_result($result,"EO_NOPARTS") == 1 ? "Yes" : "No";
		$EO_NOTOOLS = odbc_result($result,"EO_NOTOOLS") == 1 ? "Yes" : "No";
		$PND_AR = odbc_result($result,"PND_AR") == 1 ? "Yes" : "No";
		$BELOW = odbc_result($result,"PND_AVL") < odbc_result($result,"PND_QTY") ? "Yes":"No";

		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_CATEGORY")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_CATEGORY") == "AIRCRAFT" ? odbc_result($result,"EO_AC_TYPE") : odbc_result($result,"EO_PN")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_EO")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_REVISION")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", date("Y-m-d", strtotime(odbc_result($result,"EO_CREATE_DATE")))) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", date("Y-m-d", strtotime(odbc_result($result,"EO_INSERT_DATE")))) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_TARGET_DATE) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_CLASSIFICATION")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_REPAIROP")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_NOPARTS) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_NOTOOLS) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_PB_STATUS")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_PB_REVIEWER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_PB_REVIEW_DATE) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_MMT_STATUS")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_MMT_REVIEWER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $EO_MMT_REVIEW_DATE) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"EO_TRAX_STATUS")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PN_TYPE")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_PN")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_DESCRIPTION")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_CATEGORY")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $PND_AR) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_QTY")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_AVL")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", odbc_result($result,"PND_ON_ORDER")) . "\",";
		$XML.= "\"" . str_replace("\"", "\"\"", $BELOW) . "\"\n";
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