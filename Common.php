<?php

session_start();

include "DB.php";

/*-----------------------------------------------------------------------------------------*/

	function ConnectDB(&$link) {
		$link = mysqli_connect("localhost", "mm", "rGnW4") or die("ConnectDB : " . mysqli_error());

		mysqli_select_db($link, GetDB_Login()) or die("ConnectDB : Could not select database");
	}

	function CloseDB(&$link) {
		mysqli_close($link);
	}

	function OpenQuery($query, &$result) {
		$result = mysqli_query($link, $query) or die("OpenQuery : " . mysqli_error());
	}

	function OpenCommand($command) {
		mysqli_query($link, $command) or die("OpenCommand : " . mysqli_error());
	}

/*-----------------------------------------------------------------------------------------*/

	function Authenticate($username, $password, &$ResultData) {

		GetLoginByLOG_USERNAME($username, $result);

		if (($ResultData = mysqli_fetch_assoc($result)) > 0) {

			if (strcmp(md5_decrypt($ResultData["LOG_PASSWORD"], "password"), $password) == 0) {
				return 1;
			}
			else {
				return 0;
			}
		}
		else {
			return 0;
		}

		mysqli_free_result($result);
	}

	function get_rnd_iv($iv_len) {

		$iv = '';

		while ($iv_len-- > 0) {
			$iv .= chr(mt_rand() & 0xff);
		}

		return $iv;
	}

	function md5_encrypt($plain_text, $password) {

		$iv_len = 16;

		$plain_text .= "\x13";
		$n = strlen($plain_text);

		if ($n % 16) $plain_text .= str_repeat("\0", 16 - ($n % 16));

		$i = 0;
		$enc_text = get_rnd_iv($iv_len);
		$iv = substr($password ^ $enc_text, 0, 512);

		while ($i < $n) {

			$block = substr($plain_text, $i, 16) ^ pack('H*', md5($iv));
			$enc_text .= $block;
			$iv = substr($block . $iv, 0, 512) ^ $password;
			$i += 16;
		}

		return base64_encode($enc_text);
	}

	function md5_decrypt($enc_text, $password) {

		$iv_len = 16;

		$enc_text = base64_decode($enc_text);
		$n = strlen($enc_text);
		$i = $iv_len;
		$plain_text = '';
		$iv = substr($password ^ substr($enc_text, 0, $iv_len), 0, 512);

		while ($i < $n) {

			$block = substr($enc_text, $i, 16);
			$plain_text .= $block ^ pack('H*', md5($iv));
			$iv = substr($block . $iv, 0, 512) ^ $password;
			$i += 16;
		}

		return preg_replace('/\\x13\\x00*$/', '', $plain_text);
	}

/*-----------------------------------------------------------------------------------------*/

	function BuilDDropdown($tablename, $selectobjectname, $valuefield, $orderfield, $selection = "0", $includeall = 1) {

		$query = "Select * from " . $tablename . " order by " . $orderfield;

		ConnectDB($link);

		OpenQuery($query, $result);

		CloseDB($link);

		$Dropdown = "<select name=\"" . $selectobjectname . "\" style=\"width:146\">";

		if ($includeall == 1) $Dropdown = $Dropdown . "<option value=\"ALL\">ALL";


		while ($ResultData = mysqli_fetch_assoc($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . $ResultData[$valuefield] . "\">" . $ResultData[$valuefield];
		}

		$Dropdown = $Dropdown . "</select>";

		mysqli_free_result($result);

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

/*-----------------------------------------------------------------------------------------*/

	function GeneratePageCounter($CurrentPage, $ResultCount, $NumPerPage, $link) {

		$PrevPage = $CurrentPage - 1;
		$NextPage = $CurrentPage + 1;

		if ($ResultCount % $NumPerPage > 0) {
			$TotalPage = intval($ResultCount / $NumPerPage) + 1;
		}
		else {
			$TotalPage = $ResultCount / $NumPerPage;
		}

		$PageCounter = "";

		if ($TotalPage == 0) {

			$PageCounter = "Page 0 of 0";
		}
		else {

			if($PrevPage != 0) {
				$PageCounter = "<a href=\"" . $link . "&P=1\">First<<</a> " . "<a href=\"" . $link . "&P=" . $PrevPage . "\">Prev<</a>";
			}

			$PageCounter = $PageCounter . " Page " . $CurrentPage . " of " . $TotalPage;

			if($NextPage != $TotalPage + 1) {
				$PageCounter = $PageCounter . " <a href=\"" . $link . "&P=" . $NextPage . "\">>Next</a>" . " <a href=\"" . $link . "&P=" . $TotalPage . "\">>>Last</a>";
			}
		}

		return $PageCounter;
	}

/*-----------------------------------------------------------------------------------------*/

	function ConnectDB_ODBC(&$link) {

		if (!$link = odbc_connect(GetDB(),'','')) exit("Connection Failed: " . $link);
	}

	function CloseDB_ODBC($link) {

		odbc_close($link);
	}

	function BuilDManufacturerDropdown($selection = "ALL") {

		$Dropdown = "<select name=\"MNU\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select EO_CATEGORY from EO_EO group by EO_CATEGORY";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $Dropdown . "<option value=\"ALL\">ALL";

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"EO_CATEGORY") . "\">" . odbc_result($result,"EO_CATEGORY");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDModelDropdown($selection = "ALL") {

		$Dropdown = "<select name=\"MOD\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select EO_AC_TYPE from EO_EO group by EO_AC_TYPE";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $Dropdown . "<option value=\"ALL\">ALL";

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"EO_AC_TYPE") . "\">" . odbc_result($result,"EO_AC_TYPE");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDATADropdown($selection = "ALL") {

		$Dropdown = "<select name=\"ATA\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select EO_ATA from EO_EO group by EO_ATA";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $Dropdown . "<option value=\"ALL\">ALL";

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"EO_ATA") . "\">" . odbc_result($result,"EO_ATA");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDClassificationDropdown($selection = "ONE-TIME", $includeall = "0") {

		$Dropdown = "<select name=\"CLS\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select CLS_CLASSIFICATION from CLS_CLASSIFICATIONS";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"CLS_CLASSIFICATION") . "\">" . odbc_result($result,"CLS_CLASSIFICATION");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDRepairOpsDropdown($selection = "FARMOUT", $includeall = "0") {

		$Dropdown = "<select name=\"REP\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select REP_REPAIROP from REP_REPAIROPS";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"REP_REPAIROP") . "\">" . odbc_result($result,"REP_REPAIROP");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDStatusDropdown($name, $selection = "NEW", $includeall = "0") {

		$Dropdown = "<select name=\"" . $name . "\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select STA_STATUS from STA_STATUS";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"STA_STATUS") . "\">" . odbc_result($result,"STA_STATUS");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDToolsStatusDropdown($selection = "NEW", $includeall = "0") {

		$Dropdown = "<select name=\"MTT\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select STA_STATUS from STA_STATUS";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"STA_STATUS") . "\">" . odbc_result($result,"STA_STATUS");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDTraxStatusDropdown($selection = "NEW", $includeall = "0") {

		$Dropdown = "<select name=\"TST\" style=\"width:146\">";

		ConnectDB_ODBC($link);

		$sSQL = "Select STATUS from [00-03 GET TRAX EO STATUSES]";

		$result = odbc_exec($link, $sSQL);

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		while (odbc_fetch_row($result)) {
			$Dropdown = $Dropdown . "<option value=\"" . odbc_result($result,"STATUS") . "\">" . odbc_result($result,"STATUS");
		}

		CloseDB_ODBC($link);

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function BuilDPartsReqDropdown($selection = "ALL", $includeall = "0") {

		$Dropdown = "<select name=\"PRT\" style=\"width:146\">";

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		$Dropdown = $Dropdown . "<option value=\"1\">YES";

		$Dropdown = $Dropdown . "<option value=\"0\">NO";

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}
	
	function BuilDToolsReqDropdown($selection = "ALL", $includeall = "0") {

		$Dropdown = "<select name=\"TRT\" style=\"width:146\">";

		$Dropdown = $includeall == 1 ? $Dropdown . "<option value=\"ALL\">ALL" : $Dropdown;

		$Dropdown = $Dropdown . "<option value=\"1\">YES";

		$Dropdown = $Dropdown . "<option value=\"0\">NO";

		$Dropdown = $Dropdown . "</select>";

		$Dropdown = str_replace("\"" . $selection . "\"", "\"" . $selection . "\" selected", $Dropdown);

		return $Dropdown;
	}

	function EOUpdateList() {

		ConnectDB_ODBC($link);

		$sSQL = "INSERT INTO EO_EO (EO_CATEGORY, EO_AC_TYPE, EO_PN, EO_EO, EO_REVISION, EO_CREATE_DATE, EO_TRAX_STATUS) SELECT CAT, AC_TYPE, PN, EO, REVISION, CREATED_DATE, STATUS  from [00-02 GET EO NOT ON LIST]";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdateList - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EODownloadStatus() {

		ConnectDB_ODBC($link);

		$sSQL = "INSERT INTO TEMP_STATUS (TEMP_EO_FILE, TEMP_EO, TEMP_STATUS) SELECT EO_FILE, EO, STATUS from [01-06 GET STATUS]";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EODownloadStatus - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOTempInsert($MANUFACTURER, $MODEL, $ATA, $FILE, $PATH, $EO_CREATE_DATE) {

		ConnectDB_ODBC($link);

		$sSQL = "INSERT INTO TEMP_EO (TEMP_MANUFACTURER, TEMP_MODEL, TEMP_ATA, TEMP_FILE, TEMP_PATH, TEMP_CREATE_DATE) values ('" . $MANUFACTURER . "', '" . $MODEL . "', '" . $ATA . "', '" . $FILE . "', '" . $PATH . "', '" . $EO_CREATE_DATE . "')";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOTempInsert - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOTempClear() {

		ConnectDB_ODBC($link);

		$sSQL = "Delete from TEMP_EO";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOTempClear - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function StatusTempClear() {

		ConnectDB_ODBC($link);

		$sSQL = "Delete from TEMP_STATUS";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "StatusTempClear - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function GetEOCount($link) {

		$sSQL = "Select Count(EO_ID) as ResultCount from EO_EO";

		$sSQL = $sSQL . GenerateWhere();

		return odbc_result(odbc_exec($link, $sSQL),"ResultCount");
	}

	function GetEO($P, $R, $link) {

		$sSQL = "Select Top " . $R . " * from (";

		$sSQL = $sSQL . "Select Top " . $P * $R . " EO_ID, EO_CATEGORY, EO_AC_TYPE, EO_PN, EO_EO, EO_REVISION, EO_INSERT_DATE, EO_PB_STATUS, EO_MMT_STATUS, EO_TRAX_STATUS, EO_CLASSIFICATION, EO_REPAIROP, EO_NOPARTS, EO_NOTOOLS, EO_TARGET_DATE, EO_CREATE_DATE, EO_PB_REVIEW_DATE, EO_PB_REVIEWER, PB_SLA, PB_SLA_TOTAL, MMT_SLA, MMT_SLA_TOTAL from ((EO_EO left join [02-01 PARTS SLA] on EO_EO.EO_ID = [02-01 PARTS SLA].PND_EO_ID) left join [02-02 TOOLS SLA] on EO_EO.EO_ID = [02-02 TOOLS SLA].PND_EO_ID)";

		$sSQL = $sSQL . GenerateWhere();

		$sSQL = $sSQL . " order by EO_ID Desc";

		$sSQL = $sSQL . ") order by EO_ID Asc";
		
		return odbc_exec($link, $sSQL);
	}

	function GenerateWhere() {
	
		$WHERE = "";
	
		if ($_SESSION["MNU"] != "ALL") {
			if ($_SESSION["MOD"] == "") {
				$WHERE = $WHERE . " and EO_AC_TYPE IS NULL";
			} else {
				$WHERE = $WHERE . " and EO_CATEGORY like '" . $_SESSION["MNU"] . "'";
			}
		}
	
		if ($_SESSION["EON"] != "") $WHERE = $WHERE . " and EO_EO like '%" . $_SESSION["EON"] . "%'";
		if ($_SESSION["PNR"] != "") $WHERE = $WHERE . " and EO_PN like '%" . $_SESSION["PNR"] . "%'";
		if ($_SESSION["MOD"] == "") $WHERE = $WHERE . " and EO_AC_TYPE IS NULL";
		if ($_SESSION["STA"] != "ALL") $WHERE = $WHERE . " and EO_PB_STATUS like '" . $_SESSION["STA"] . "'";
		if ($_SESSION["CLS"] != "ALL") $WHERE = $WHERE . " and EO_CLASSIFICATION like '" . $_SESSION["CLS"] . "'";
		if ($_SESSION["REP"] != "ALL") $WHERE = $WHERE . " and EO_REPAIROP like '" . $_SESSION["REP"] . "'";
		if ($_SESSION["PRT"] != "ALL") $WHERE = $WHERE . " and EO_NOPARTS = " . $_SESSION["PRT"] . "";
		if ($_SESSION["TRT"] != "ALL") $WHERE = $WHERE . " and EO_NOTOOLS = " . $_SESSION["TRT"] . "";
		if ($_SESSION["TST"] != "ALL") $WHERE = $WHERE . " and EO_TRAX_STATUS like '" . $_SESSION["TST"] . "'";
		if ($_SESSION["MTT"] != "ALL") $WHERE = $WHERE . " and EO_MMT_STATUS like '" . $_SESSION["MTT"] . "'";
		if ($_SESSION["STT"] != "") $WHERE = $WHERE . " and EO_CREATE_DATE >= #" . $_SESSION["STT"] . "#";
		if ($_SESSION["END"] != "") $WHERE = $WHERE . " and EO_CREATE_DATE <= #" . $_SESSION["END"] . "#";
		
		if ($WHERE != "") $WHERE = " where " . trim($WHERE, " and");
	
		return $WHERE;
	}

	function SetSessionVars() {
		
		$_SESSION["EON"] = (isset($_POST["EON"])) ? trim($_POST["EON"]) : "";
		$_SESSION["PNR"] = (isset($_POST["PNR"])) ? trim($_POST["PNR"]) : "";
		$_SESSION["MNU"] = (isset($_POST["MNU"])) ? trim($_POST["MNU"]) : "ALL";
		$_SESSION["MOD"] = (isset($_POST["MOD"])) ? trim($_POST["MOD"]) : "ALL";
		$_SESSION["STA"] = (isset($_POST["STA"])) ? trim($_POST["STA"]) : "ALL";
		$_SESSION["CLS"] = (isset($_POST["CLS"])) ? trim($_POST["CLS"]) : "ALL";
		$_SESSION["REP"] = (isset($_POST["REP"])) ? trim($_POST["REP"]) : "ALL";
		$_SESSION["PRT"] = (isset($_POST["PRT"])) ? trim($_POST["PRT"]) : "ALL";
		$_SESSION["TRT"] = (isset($_POST["TRT"])) ? trim($_POST["TRT"]) : "ALL";
		$_SESSION["TST"] = (isset($_POST["TST"])) ? trim($_POST["TST"]) : "ALL";
		$_SESSION["MTT"] = (isset($_POST["MTT"])) ? trim($_POST["MTT"]) : "ALL";
		$_SESSION["STT"] = (isset($_POST["STT"])) ? trim($_POST["STT"]) : "";
		$_SESSION["END"] = (isset($_POST["END"])) ? trim($_POST["END"]) : "";
	}

	function GenerateLinks() {
	
		$_SESSION["$MNU"] = (isset($_POST["MNU"])) ? trim($_POST["MNU"]) : "ALL";
		$_SESSION["$MOD"] = (isset($_POST["MOD"])) ? trim($_POST["MOD"]) : "ALL";
		$_SESSION["$STA"] = (isset($_POST["STA"])) ? trim($_POST["STA"]) : "ALL";
		$_SESSION["$CLS"] = (isset($_POST["CLS"])) ? trim($_POST["CLS"]) : "ALL";
		$_SESSION["$REP"] = (isset($_POST["REP"])) ? trim($_POST["REP"]) : "ALL";
		$_SESSION["$PRT"] = (isset($_POST["PRT"])) ? trim($_POST["PRT"]) : "ALL";
		$_SESSION["$TRT"] = (isset($_POST["TRT"])) ? trim($_POST["TRT"]) : "ALL";
		$_SESSION["$TST"] = (isset($_POST["TST"])) ? trim($_POST["TST"]) : "ALL";
		$_SESSION["$MTT"] = (isset($_POST["MTT"])) ? trim($_POST["MTT"]) : "ALL";
		$_SESSION["$STT"] = (isset($_POST["STT"])) ? trim($_POST["STT"]) : "";
		$_SESSION["$END"] = (isset($_POST["END"])) ? trim($_POST["END"]) : "";

		if($TRT != "ALL" || $MNU != "ALL" || $MOD != "ALL" || $CLS != "ALL" || $STA != "ALL" || $REP != "ALL" || $PRT != "ALL" || $TRT != "ALL" || $TST != "ALL" || $MTT != "ALL" || $STT != "" || $END != "") {

			$sSQL = $sSQL . " where ";

			if ($MNU != "ALL") $WHERE = $WHERE . " and EO_CATEGORY like '" . $MNU . "'";
			if ($MOD != "ALL") $WHERE = $WHERE . " and EO_AC_TYPE like '" . $MOD . "'";
			if ($STA != "ALL") $WHERE = $WHERE . " and EO_STATUS like '" . $STA . "'";
			if ($CLS != "ALL") $WHERE = $WHERE . " and EO_CLASSIFICATION like '" . $CLS . "'";
			if ($REP != "ALL") $WHERE = $WHERE . " and EO_REPAIROP like '" . $REP . "'";
			if ($PRT != "ALL") $WHERE = $WHERE . " and EO_NOPARTS = " . $PRT . "";
			if ($TRT != "ALL") $WHERE = $WHERE . " and EO_NOTOOLS = " . $TRT . "";
			if ($TST != "ALL") $WHERE = $WHERE . " and EO_TRAX_STATUS like '" . $TST . "'";
			if ($MTT != "ALL") $WHERE = $WHERE . " and EO_MMT_STATUS like '" . $MTT . "'";
			if ($STT != "") $WHERE = $WHERE . " and EO_CREATE_DATE >= #" . $STT . "#";
			if ($END != "") $WHERE = $WHERE . " and EO_CREATE_DATE <= #" . $END . "#";
		}
		
		return $WHERE;
	}

	function GetEODownload($link) {

		$sSQL = "Select * from (EO_EO left join PN_DETAILS on EO_EO.EO_ID = PN_DETAILS.PND_EO_ID) left join PN_PNS on PN_DETAILS.PND_PN_ID = PN_PNS.PN_ID";

		$sSQL = $sSQL . GenerateWhere();

		return odbc_exec($link, $sSQL);
	}

	function GetEOwithPNs($MNU, $MOD, $ATA, $STA, $CLS, $REP, $PRT, $TST, $STT, $END, $link) {

		$sSQL = "Select EO_MANUFACTURER, EO_MODEL, EO_ATA, EO_FILE, EO_EO, EO_STATUS, EO_TRAX_STATUS, EO_CLASSIFICATION, EO_REPAIROP, EO_NOPARTS, EO_SUPPORT, EO_TARGET_DATE, EO_CREATE_DATE, EO_REV_DATE, EO_REVIEWER, PND_PN, PND_DESCRIPTION, PND_CATEGORY, PND_QTY, PND_AVL, PND_ON_ORDER, PND_AR from EO_EO left join PN_DETAILS on EO_EO.EO_FILE = PN_DETAILS.PND_EO";

		$WHERE = "";

		if($MNU != "ALL" || $MOD != "ALL" || $ATA != "ALL" || $CLS != "ALL" || $STA != "ALL" || $REP != "ALL" || $PRT != "ALL" || $TST != "ALL" || $STT != "" || $END != "") {

			$sSQL = $sSQL . " where ";

			if ($MNU != "ALL") $WHERE = $WHERE . " and EO_MANUFACTURER like '" . $MNU . "'";
			if ($MOD != "ALL") $WHERE = $WHERE . " and EO_MODEL like '" . $MOD . "'";
			if ($ATA != "ALL") $WHERE = $WHERE . " and EO_ATA like '" . $ATA . "'";
			if ($STA != "ALL") $WHERE = $WHERE . " and EO_STATUS like '" . $STA . "'";
			if ($CLS != "ALL") $WHERE = $WHERE . " and EO_CLASSIFICATION like '" . $CLS . "'";
			if ($REP != "ALL") $WHERE = $WHERE . " and EO_REPAIROP like '" . $REP . "'";
			if ($PRT != "ALL") $WHERE = $WHERE . " and EO_NOPARTS = " . $PRT . "";
			if ($TST != "ALL") $WHERE = $WHERE . " and EO_TRAX_STATUS like '" . $TST . "'";
			if ($STT != "") $WHERE = $WHERE . " and EO_CREATE_DATE >= #" . $STT . "#";
			if ($END != "") $WHERE = $WHERE . " and EO_CREATE_DATE <= #" . $END . "#";
		}

		$sSQL = $sSQL . trim($WHERE, " and");

		return odbc_exec($link, $sSQL);
	}

	function GetEObyEO_FILE($EO_FILE, $link) {

		$sSQL = "Select * from EO_EO where EO_FILE = '" . $EO_FILE . "'";

		return odbc_exec($link, $sSQL);
	}

	function GetEObyEO_ID($EO_ID, $link) {

		$sSQL = "Select * from EO_EO where EO_ID = " . $EO_ID;

		return odbc_exec($link, $sSQL);
	}

	function GetFILESbyEO($FIL_EO, $link) {

		$sSQL = "Select * from FIL_FILES where FIL_EO = " . $FIL_EO;

		return odbc_exec($link, $sSQL);
	}

	function GetPNSbyEO($PN_EO_ID, $TYPE, $link) {

		$sSQL = "Select * from PN_PNS left join PN_DETAILS on PN_PNS.PN_ID = PN_DETAILS.PND_PN_ID where PN_EO_ID = " . $PN_EO_ID . " and PN_TYPE = '" . $TYPE . "'";

		return odbc_exec($link, $sSQL);
	}

	function EOQtyClear() {

		ConnectDB_ODBC($link);

		$sSQL = "Delete from PN_DETAILS";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOQtyClear - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOUpdateQty() {

		ConnectDB_ODBC($link);

		$sSQL = "Insert into PN_DETAILS (PND_PN_ID, PND_EO_ID, PND_PN, PND_DESCRIPTION, PND_CATEGORY, PND_QTY, PND_AVL, PND_ON_ORDER, PND_SLA, PND_SLATOTAL, PND_AR) SELECT PN_ID, PN_EO_ID, PN_PN, PN_DESCRIPTION, CATEGORY, PN_QTY, AVL, ON_ORDER, SLA, SLATOTAL, PN_AR from [01-04 CONSOLIDATE]";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdateQty - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOUpdate($EO_TARGET_DATE, $EO_CLASSIFICATION, $EO_REPAIROP, $EO_NOPARTS, $EO_SUPPORT, $EO_STATUS, $EO_MODIFIED_DATE, $MNU, $MOD, $ATA, $FIL) {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO set EO_TARGET_DATE = '" . $EO_TARGET_DATE . "', EO_CLASSIFICATION = '" . $EO_CLASSIFICATION . "', EO_REPAIROP = '" . $EO_REPAIROP . "', EO_NOPARTS = '" . $EO_NOPARTS . "', EO_SUPPORT = '" . $EO_SUPPORT . "', EO_STATUS = '" . $EO_STATUS . "', EO_MODIFIED_DATE = '" . $EO_MODIFIED_DATE . "' where EO_MANUFACTURER = '" . $MNU . "' and EO_MODEL = '" . $MOD . "' and EO_ATA = '" . $ATA . "' and EO_FILE = '" . $FIL . "'";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdate - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}
	
	function EOUpdateParts($EO_ID, $EO_TARGET_DATE, $EO_CLASSIFICATION, $EO_REPAIROP, $EO_SUPPORT, $EO_MODIFIED_DATE, $EO_NOPARTS, $EO_PB_STATUS) {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO set EO_TARGET_DATE = '" . $EO_TARGET_DATE . "', EO_CLASSIFICATION = '" . $EO_CLASSIFICATION . "', EO_REPAIROP = '" . $EO_REPAIROP . "', EO_SUPPORT = '" . $EO_SUPPORT . "', EO_MODIFIED_DATE = '" . $EO_MODIFIED_DATE . "', EO_NOPARTS = " . $EO_NOPARTS . ", EO_PB_STATUS = '" . $EO_PB_STATUS . "' where EO_ID = " . $EO_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdateParts - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}
	
	function EOUpdateTools($EO_ID, $EO_NOTOOLS, $EO_MMT_STATUS) {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO set EO_NOTOOLS = " . $EO_NOTOOLS . ", EO_MMT_STATUS = '" . $EO_MMT_STATUS . "' where EO_ID = " . $EO_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdateParts - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOMatchStatusWithTRAX() {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO left join TEMP_STATUS on EO_EO.EO_FILE = TEMP_STATUS.TEMP_EO_FILE set EO_EO.EO_TRAX_STATUS = TEMP_STATUS.TEMP_STATUS, EO_EO.EO_EO = TEMP_STATUS.TEMP_EO";

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOMatchStatusWithTRAX - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function EOUpdatePartsStatus($EO_ID, $EO_PB_REVIEWER, $EO_PB_REVIEW_DATE) {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO set EO_PB_REVIEWER = '" . $EO_PB_REVIEWER . "', EO_PB_REVIEW_DATE = '" . $EO_PB_REVIEW_DATE . "' where EO_ID = " . $EO_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdatePartsStatus - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}
	
	function EOUpdateToolsStatus($EO_ID, $EO_MMT_REVIEWER, $EO_MMT_REVIEW_DATE) {

		ConnectDB_ODBC($link);

		$sSQL = "UPDATE EO_EO set EO_MMT_REVIEWER = '" . $EO_MMT_REVIEWER . "', EO_MMT_REVIEW_DATE = '" . $EO_MMT_REVIEW_DATE . "' where EO_ID = " . $EO_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "EOUpdateToolsStatus - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function GetEOPartsStatus($EO_ID) {

		ConnectDB_ODBC($link);

		$sSQL = "Select EO_PB_STATUS from EO_EO where EO_ID = " . $EO_ID;

		$result = odbc_exec($link, $sSQL);

		odbc_fetch_row($result);

		return odbc_result($result,"EO_PB_STATUS");

		CloseDB_ODBC($link);
	}
	
	function GetEOToolsStatus($EO_ID) {

		ConnectDB_ODBC($link);

		$sSQL = "Select EO_MMT_STATUS from EO_EO where EO_ID = " . $EO_ID;

		$result = odbc_exec($link, $sSQL);

		odbc_fetch_row($result);

		return odbc_result($result,"EO_MMT_STATUS");

		CloseDB_ODBC($link);
	}

	function GetEODate() {

		ConnectDB_ODBC($link);

		$sSQL = "Select MAX(EO_INSERT_DATE) as EODATE from EO_EO";

		$result = odbc_exec($link, $sSQL);

		odbc_fetch_row($result);

		return odbc_result($result,"EODATE");

		CloseDB_ODBC($link);
	}

	function GetEOQtyDate() {

		ConnectDB_ODBC($link);

		$sSQL = "Select MAX(PND_DATE) as PNDATE from PN_DETAILS";

		$result = odbc_exec($link, $sSQL);

		odbc_fetch_row($result);

		return odbc_result($result,"PNDATE");

		CloseDB_ODBC($link);
	}

	function FileInsert($vFIL_EO, $vFIL_DESC, $vFIL_LOCATION, $vFIL_USER) {

		ConnectDB_ODBC($link);

		$sSQL = "Insert into FIL_FILES (FIL_EO, FIL_DESC, FIL_LOCATION, FIL_USER) values ('" . $vFIL_EO . "', '" . $vFIL_DESC . "', '" . $vFIL_LOCATION . "', '" . $vFIL_USER . "')";

		odbc_exec($link, $sSQL);

		$result = odbc_exec($link, "select @@identity as IDENT");

		odbc_fetch_row($result);

		$ID = odbc_result($result,"IDENT");

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "FileInsert - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);

		return $ID;
	}

	function FileDelete($vFIL_ID) {

		ConnectDB_ODBC($link);

		$sSQL = "Delete from FIL_FILES where FIL_ID = " . $vFIL_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "FileDelete - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function PNInsert($vEO_ID, $vPN, $vQTY, $vAR, $vTYPE) {

		ConnectDB_ODBC($link);

		$sSQL = "Insert into PN_PNS (PN_EO_ID, PN_PN, PN_QTY, PN_AR, PN_TYPE) values ('" . $vEO_ID . "', '" . $vPN . "', " . $vQTY . ", " . $vAR . ", '" . $vTYPE . "')";
		
		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "PNInsert - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function PNDelete($vPN_ID) {

		ConnectDB_ODBC($link);

		$sSQL = "Delete from PN_PNS where PN_ID = " . $vPN_ID;

		odbc_exec($link, $sSQL);

		$sSQL = "Delete from PN_DETAILS where PND_PN_ID = " . $vPN_ID;

		odbc_exec($link, $sSQL);

		CloseDB_ODBC($link);

		$AUD_AUDIT_ID = NULL;
		$AUD_SYSTEM = $_SESSION["SYSTEM"];
		$AUD_ACTION = "PNDelete - " . addslashes($sSQL);
		$AUD_INDEX = 0;
		$AUD_BY = $_SESSION["USER_ID"];

		AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);
	}

	function GetBGColor($VALUE) {

		if ($VALUE == 0) {
			//GREEN
			return "#00FF00";
		}
		else {
			//RED
			return "#FF0000";
		}
	}

	function GetBGColorPercentage($VALUE, $PARTSREQ, $STATUS) {

		if ($PARTSREQ == 'No' && $STATUS != 'NEW') { 

			//GREEN
			return "#00FF00";
		}
		elseif ($VALUE >= 85) {
			//GREEN
			return "#00FF00";
		}
		else {
			//RED
			return "#FF0000";
		}
	}

/*-----------------------------------------------------------------------------------------*/

	function GetEOSummaryByStatus($link) {

		$sSQL = "Select EO_STATUS, COUNT(EO_STATUS) as EOSTATUS from EO_EO group by EO_STATUS";

		return odbc_exec($link, $sSQL);
	}

	function GetEOSummaryForCleanup($link) {

		$sSQL = "Select EO_STATUS, COUNT(EO_STATUS) as EOSTATUS from EO_EO where EO_CREATE_DATE < #01-May-2013# group by EO_STATUS";

		return odbc_exec($link, $sSQL);
	}

	function GetEOSummaryForReview($link) {

		$sSQL = "Select EO_STATUS, COUNT(EO_STATUS) as EOSTATUS from EO_EO where EO_CREATE_DATE >= #01-May-2013# group by EO_STATUS";

		return odbc_exec($link, $sSQL);
	}

	function GetEOSummaryForReviewSLA($link) {

		$sSQL = "Select CATEGORY, COUNT(CATEGORY) as CATEGORYCOUNT from [02-01 CLASSIFY EO] group by CATEGORY";

		return odbc_exec($link, $sSQL);
	}

/*-----------------------------------------------------------------------------------------*/

	function AuditInsert(&$rAUD_AUDIT_ID, $vAUD_SYSTEM, $vAUD_ACTION, $vAUD_INDEX, $vAUD_BY) {

		ConnectDB($link);

		$sSQL = "Insert into AUD_AUDIT values (NULL, '" . $vAUD_SYSTEM . "', '" . $vAUD_ACTION . "', " . $vAUD_INDEX . ", NULL, '" . $vAUD_BY . "')";

		mysqli_query($link, $sSQL) or die("AuditInsert failed : " . mysqli_error());

		$rAUD_AUDIT_ID = mysqli_insert_id($link);

		CloseDB($link);
	}

/*-----------------------------------------------------------------------------------------*/

if (!isset($_SESSION["USER_ID"])) {
	header ("Location: Session_Expire.php");
}

?>