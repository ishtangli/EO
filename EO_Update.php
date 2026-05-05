<?php
	include 'Common.php';

	$EO = $_GET["EO"];

	ConnectDB_ODBC($link);

	$result = GetEObyEO_ID($EO, $link);

	odbc_fetch_row($result);

	$EO_CATEGORY = odbc_result($result,"EO_CATEGORY");
	$EO_AC_TYPE = odbc_result($result,"EO_AC_TYPE");
	$EO_EO = odbc_result($result,"EO_EO");
	$EO_CREATE_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_CREATE_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_CREATE_DATE")));
	$EO_INSERT_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_INSERT_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_INSERT_DATE")));
	$EO_MODIFIED_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_MODIFIED_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_MODIFIED_DATE")));
	$EO_TARGET_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE")));
	$EO_CLASSIFICATION = odbc_result($result,"EO_CLASSIFICATION");
	$EO_REPAIROP = odbc_result($result,"EO_REPAIROP");
	$EO_NOPARTS = odbc_result($result,"EO_NOPARTS");
	$EO_NOTOOLS = odbc_result($result,"EO_NOTOOLS");
	$EO_SUPPORT = odbc_result($result,"EO_SUPPORT");
	$EO_PB_REVIEWER = odbc_result($result,"EO_PB_REVIEWER");
	$EO_MMT_REVIEWER = odbc_result($result,"EO_MMT_REVIEWER");
	$EO_PB_REVIEW_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE")));
	$EO_MMT_REVIEW_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_MMT_REVIEW_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_MMT_REVIEW_DATE")));	
	$EO_PB_STATUS = odbc_result($result,"EO_PB_STATUS");
	$EO_MMT_STATUS = odbc_result($result,"EO_MMT_STATUS");
	$EO_TRAX_STATUS = odbc_result($result,"EO_TRAX_STATUS");
	$EO_ACTIVE = odbc_result($result,"EO_ACTIVE");

	CloseDB_ODBC($link);

	$YESPARTS = "";
	$NOPARTS = "";
	$YESTOOLS = "";
	$NOTOOLS = "";

	if ($EO_NOPARTS == 1) {
		$YESPARTS = "CHECKED";
	}
	else {
		$NOPARTS = "CHECKED";
	}
	
	if ($EO_NOTOOLS == 1) {
		$YESTOOLS = "CHECKED";
	}
	else {
		$NOTOOLS = "CHECKED";
	}

	$SUPPORTYES = "";
	$SUPPORTNO = "";

	if ($EO_SUPPORT == 1) {
		$SUPPORTYES = "CHECKED";
	}
	else {
		$SUPPORTNO = "CHECKED";
	}

	$CurrentPage = (isset($_GET["P"])) ? $_GET["P"] : 1;

	$SUBMITVARS = "EO=" . $EO . "&P=" . $CurrentPage;

	//$EOhref = "javascript:void(window.open('file://" . GetLocation() . $EO_PATH . "','EOViewWindow','height=600,width=900,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no'));";
?>

<html>

<script language="JavaScript" src="calendar_db.js"></script>
<link rel="stylesheet" href="calendar.css">

<body>

	<form name="EOUpdate" method="post" action="EO_Update_Parts_Action.php?<?php echo $SUBMITVARS; ?>">

		<center>

		<font size="5"><b><?php echo $EO_EO; ?></b></font><br>

		<hr>

		<font size="3"><i>EO Information</i></font>

		<br>
		<br>

		<table border="0" cellspace="1" width="40%">
			<tr>
				<td width="50%">
					<font size="3"><b>EO Date</b></font>
				</td>
				<td width="50%">
					<font size="3"><?php echo $EO_CREATE_DATE; ?></font>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Upload Date</b></font>
				</td>
				<td width="50%">
					<font size="3"><?php echo $EO_INSERT_DATE; ?></font>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Target Date</b></font>
				</td>
				<td width="50%">
					<input name="EO_TARGET_DATE" value="<?php echo $EO_TARGET_DATE; ?>" readonly>
					<script language="JavaScript">
						new tcal ({
							// form name
							'formname': 'EOUpdate',
							// input name
							'controlname': 'EO_TARGET_DATE'
						});
					</script>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Industry Support</b></font>
				</td>
				<td width="50%">
					<input type="radio" name="EO_SUPPORT" value="1" <?php echo $SUPPORTYES; ?>>YES
					<input type="radio" name="EO_SUPPORT" value="0" <?php echo $SUPPORTNO; ?>>NO
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Classification</b></font>
				</td>
				<td width="50%">
					<?php echo BuilDClassificationDropdown($EO_CLASSIFICATION); ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Repair Type</b></font>
				</td>
				<td width="50%">
					<?php echo BuilDRepairOpsDropdown($EO_REPAIROP); ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Trax Status</b></font>
				</td>
				<td width="50%">
					<?php echo $EO_TRAX_STATUS; ?>
				</td>
			</tr>
		</table>

		<br>

		<hr>

		<center>

		<font size="3"><i>Parts Information</i></font>

		<br>
		<br>

		<table border="0" cellspace="1" width="40%">
			<tr>
				<td width="50%">
					<font size="3"><b>Parts Required</b></font>
				</td>
				<td width="50%">
					<input type="radio" name="EO_NOPARTS" value="1" <?php echo $YESPARTS; ?>>YES
					<input type="radio" name="EO_NOPARTS" value="0" <?php echo $NOPARTS; ?>>NO
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Parts Review Status</b></font>
				</td>
				<td width="50%">
					<?php echo BuilDStatusDropdown("EO_PB_STATUS", $EO_PB_STATUS); ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Parts Reviewed by</b></font>
				</td>
				<td width="50%">
					<?php echo $EO_PB_REVIEWER; ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Parts Review Date</b></font>
				</td>
				<td width="50%">
					<?php echo $EO_PB_REVIEW_DATE; ?>
				</td>
			</tr>
		</table>

		<br>

		<input type="submit" value="Update EO and Parts Info">

	</form>
	
	<br>
	<br>

	<form name="PNUpdate" method="post" action="PN_Delete_Action.php?<?php echo $SUBMITVARS; ?>">

		<font size=3><i>Inventory Status as of <?php echo date("M d, Y", strtotime(GetEOQtyDate())); ?></i></font>

		<br>
		<br>


		<table border="0" cellspace="1" width="100%">

			<tr>
				<th valign="top" width="150">
					<font size="2">
						<i>PN</i>
					</font>
				</th>
				<th valign="top">
					<font size="2">
						<i>Desc</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Category</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Qty</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>AR</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Available</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>On-Order</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Status</i>
					</font>
				</th>
			</tr>

			<?php

				ConnectDB_ODBC($link);

				$result = GetPNSbyEO($EO, "PARTS", $link);

				$BGCount=0;

				while (odbc_fetch_row($result)) {

					if ($BGCount % 2 == 0) {
						$BGColor="#FFFFB4";
						$BGCount++;
					}
					else {	
						$BGColor="#ADD2D3";
						$BGCount++;
					}
			?>

			<tr>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<input type="checkbox" name="PN_ID[]" value="<?php echo odbc_result($result,"PN_ID"); ?>"><?php echo odbc_result($result,"PN_PN"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo (strlen(odbc_result($result,"PND_DESCRIPTION")) > 50) ? substr(odbc_result($result,"PND_DESCRIPTION"), 0, 50) . "..." : odbc_result($result,"PND_DESCRIPTION"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_CATEGORY"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PN_QTY"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PN_AR") == 1 ? "Yes":"No"; ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_AVL"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_ON_ORDER"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColor(odbc_result($result,"PND_SLA")); ?>">
					<font size="2">
					</font>
				</td>
			</tr>

			<?php
				}
				CloseDB_ODBC($link);
			?>

		</table>

		<br>

		<input type="button" value="Add New PN" onClick="window.location='PN_Insert.php?<?php echo $SUBMITVARS; ?>&T=PARTS';">
		<input type="submit" value="Delete Selected">

		<br>

		<input type="button" value="Update EO Quantities" onClick="window.open('EO_UpdateQty.php','EOQtyWindow','height=600,width=800,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no');">

		<br>
		<br>

		<hr>

	</form>

	<form name="EOUpdate" method="post" action="EO_Update_Tools_Action.php?<?php echo $SUBMITVARS; ?>">

		<center>

		<font size="3"><i>Tools Information</i></font>

		<br>
		<br>

		<table border="0" cellspace="1" width="40%">
			<tr>
				<td width="50%">
					<font size="3"><b>Tools Required</b></font>
				</td>
				<td width="50%">
					<input type="radio" name="EO_NOTOOLS" value="1" <?php echo $YESTOOLS; ?>>YES
					<input type="radio" name="EO_NOTOOLS" value="0" <?php echo $NOTOOLS; ?>>NO
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Tools Review Status</b></font>
				</td>
				<td width="50%">
					<?php echo BuilDStatusDropdown("EO_MMT_STATUS", $EO_MMT_STATUS); ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Tools Reviewed by</b></font>
				</td>
				<td width="50%">
					<?php echo $EO_MMT_REVIEWER; ?>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<font size="3"><b>Tools Review Date</b></font>
				</td>
				<td width="50%">
					<?php echo $EO_MMT_REVIEW_DATE; ?>
				</td>
			</tr>
		</table>

		<br>

		<input type="submit" value="Update Tools Info">

	</form>
	
	<br>
	<br>

	<form name="PNUpdate" method="post" action="PN_Delete_Action.php?<?php echo $SUBMITVARS; ?>">

		<font size=3><i>Tools Status as of <?php echo date("M d, Y", strtotime(GetEOQtyDate())); ?></i></font>

		<br>
		<br>


		<table border="0" cellspace="1" width="100%">

			<tr>
				<th valign="top" width="150">
					<font size="2">
						<i>PN</i>
					</font>
				</th>
				<th valign="top">
					<font size="2">
						<i>Desc</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Category</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Qty</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>AR</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Available</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>On-Order</i>
					</font>
				</th>
				<th valign="top" width="80">
					<font size="2">
						<i>Status</i>
					</font>
				</th>
			</tr>

			<?php

				ConnectDB_ODBC($link);

				$result = GetPNSbyEO($EO, "TOOLS", $link);

				$BGCount=0;

				while (odbc_fetch_row($result)) {

					if ($BGCount % 2 == 0) {
						$BGColor="#FFFFB4";
						$BGCount++;
					}
					else {	
						$BGColor="#ADD2D3";
						$BGCount++;
					}
			?>

			<tr>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<input type="checkbox" name="PN_ID[]" value="<?php echo odbc_result($result,"PN_ID"); ?>"><?php echo odbc_result($result,"PN_PN"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo (strlen(odbc_result($result,"PND_DESCRIPTION")) > 50) ? substr(odbc_result($result,"PND_DESCRIPTION"), 0, 50) . "..." : odbc_result($result,"PND_DESCRIPTION"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_CATEGORY"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PN_QTY"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PN_AR") == 1 ? "Yes":"No"; ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_AVL"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<?php echo odbc_result($result,"PND_ON_ORDER"); ?>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColor(odbc_result($result,"PND_SLA")); ?>">
					<font size="2">
					</font>
				</td>
			</tr>

			<?php
				}
				CloseDB_ODBC($link);
			?>

		</table>

		<br>

		<input type="button" value="Add New PN" onClick="window.location='PN_Insert.php?<?php echo $SUBMITVARS; ?>&T=TOOLS';">
		<input type="submit" value="Delete Selected">

		<br>

		<input type="button" value="Update Tools Quantities" onClick="window.open('EO_UpdateQty.php','EOQtyWindow','height=600,width=800,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no');">

		</center>
	</form>

</body>
</html>