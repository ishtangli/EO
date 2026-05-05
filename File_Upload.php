<?php
	include 'Common.php';

	$MNU = $_GET["MNU"];
	$MOD = $_GET["MOD"];
	$ATA = $_GET["ATA"];
	$FIL = $_GET["FIL"];

	$SUBMITVARS = "MNU=" . $MNU . "&MOD=" . $MOD . "&ATA=" . $ATA . "&FIL=" . $FIL
?>

<html>
<script type="text/javascript">
	function CheckValues() {
		errormsg = "";
		if (document.FileUpload.FIL_DESC.value == "") errormsg = errormsg + "DESCRIPTION is required.\r\n";
		if (document.FileUpload.FIL_LOCATION.value == "") errormsg = errormsg + "No FILE selected.\r\n";
		if (errormsg != "") {
			alert(errormsg);
		}
		else {
			document.FileUpload.submit();
		}
	}
</script>
<script language="JavaScript" src="calendar_db.js"></script>
<link rel="stylesheet" href="calendar.css">
<body>

	<form name="FileUpload" enctype="multipart/form-data" method="post" action="File_Upload_Action.php?<?php echo $SUBMITVARS; ?>">

		<center>

		<table border="0" cellspace="1" width="50%">
			<tr>
				<td valign="top" bgcolor="#ADD2D3" width="35%">
					<font size="3">
						Description
					</font>
				</td>
				<td bgcolor="#FFFFB4">	
					<font size="3">
						<textarea name="FIL_DESC" rows="8"></textarea>
					</font>
				</td>
			</tr>
			<tr>
				<td valign="top" bgcolor="#ADD2D3" width="35%">
					<font size="3">
						Document
					</font>
				</td>
				<td bgcolor="#FFFFB4">	
					<font size="3">
						<input type="hidden" name="MAX_FILE_SIZE" value="10485760">
						<input type="file" name="FIL_LOCATION">
					</font>
				</td>
			</tr>
		</table>

		<br>

		<input type="button" value="Cancel" onClick="window.location='EO_Update.php?<?php echo $SUBMITVARS; ?>';">
		<input type="button" value="Upload File" onClick="CheckValues();">

		</center>
	</form>

</body>
</html>