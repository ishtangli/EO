<?php
	include "Login_Script.php";

	$LOG_UID = $_POST["LOG_UID"];
	$LOG_PWD = $_POST["LOG_PWD"];

	if (Authenticate($LOG_UID, $LOG_PWD, $ResultData) == 1) {

		if ($ResultData["LOG_PWD_SET"] == 0) {

			$AUD_AUDIT_ID = NULL;
			$AUD_SYSTEM = GetSystem();
			$AUD_ACTION = "1ST LOGIN";
			$AUD_INDEX = 0;
			$AUD_BY = $LOG_UID;

			AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);

			header ("Location: Login_Update.php?ID=" . $ResultData["LOG_ID"] . "&UID=" . $ResultData["LOG_UID"]);
		}
		else {

			session_cache_expire(180);

			session_start();

			$_SESSION["USER_ID"] = $ResultData["LOG_UID"];
			$_SESSION["RIGHTS"] = $ResultData["LOG_ADMIN"];
			$_SESSION["SYSTEM"] = GetSystem();

			$AUD_AUDIT_ID = NULL;
			$AUD_SYSTEM = $_SESSION["SYSTEM"];
			$AUD_ACTION = "LOGIN";
			$AUD_INDEX = 0;
			$AUD_BY = $_SESSION["USER_ID"];

			AuditInsert($AUD_AUDIT_ID, $AUD_SYSTEM, $AUD_ACTION, $AUD_INDEX, $AUD_BY);

			header ("Location: EO_Browse_iFrames.php");
		}
	}
	else {
		header ("Location: Login_Error.php");
	}
?>