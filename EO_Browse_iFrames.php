<?php
	include 'Common.php';

	SetSessionVars();
?>

<html>

<script language="JavaScript" src="calendar_db.js"></script>
<link rel="stylesheet" href="calendar.css">

<title>
	<?php echo $_SESSION["SYSTEM"]; ?>
</title>
<body>

	<table border="1" width="100%">
		<tr>
			<td valign="top">
				<?php include 'Menu.php'; ?>
			</td>
		</tr>
		<tr>
			<td valign="top">

				<font size="4">
					<b>Browse EOs</b>
				</font>

				<br>
				<br>

				<center>

				<form name="EOBrowser" method="post" action="EO_Browse_iFrames.php">

					<table border="0" cellspace="1">
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>EO Number</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>PN</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<input name="EON" type="text" value="<?php echo $_SESSION["EON"]; ?>">
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<input name="PNR" type="text" value="<?php echo $_SESSION["PNR"]; ?>">
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>Category</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>Aircraft</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>Trax Status</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<?php echo BuilDManufacturerDropdown($_SESSION["MNU"], 1); ?>
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<?php echo BuilDModelDropdown($_SESSION["MOD"], 1); ?>
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<?php echo BuilDTraxStatusDropdown($_SESSION["TST"], 1); ?>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>EO Type</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>Repair Option</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<?php echo BuilDClassificationDropdown($_SESSION["CLS"], 1); ?>
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<?php echo BuilDRepairOpsDropdown($_SESSION["REP"], 1); ?>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>Parts Required</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>PB Status</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<?php echo BuilDPartsReqDropdown($_SESSION["PRT"], 1); ?>
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<?php echo BuilDStatusDropdown("STA", $_SESSION["STA"], 1); ?>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>Tools Required</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>MMT Status</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<?php echo BuilDToolsReqDropdown($_SESSION["TRT"], 1); ?>
								</font>
							</td>
							<td valign="top">
								<font size="2">
									<?php echo BuilDStatusDropdown("MTT", $_SESSION["MTT"], 1); ?>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top" width="150">
								<font size="2">
									<i>Start Date</i>
								</font>
							</td>
							<td valign="top" width="150">
								<font size="2">
									<i>End Date</i>
								</font>
							</td>
						</tr>
						<tr>
							<td valign="top">
								<font size="2">
									<input name="STT" value="<?php echo $_SESSION["STT"]; ?>" style="width:125px" readonly>
								</font>
								<script language="JavaScript">
									new tcal ({
										// form name
										'formname': 'EOBrowser',
										// input name
										'controlname': 'STT'
									});
								</script>
							</td>
							<td valign="top">
								<font size="2">
									<input name="END" value="<?php echo $_SESSION["END"]; ?>" style="width:125px" readonly>
								</font>
								<script language="JavaScript">
									new tcal ({
										// form name
										'formname': 'EOBrowser',
										// input name
										'controlname': 'END'
									});
								</script>
							</td>
						</tr>
					</table>

					<br>

					<input type="submit" value="Search">

					<br>
					<br>

					<input type="button" value="Refresh" onClick="document.getElementById('EOFrame').contentWindow.location.reload(true);" style="width='200';">
					<input type="button" value="Reset Selection" onClick="window.location='EO_Browse_iFrames.php';" style="width='200';">

					<br>
					<br>

					<input type="button" value="Update EO List" onClick="window.open('EO_UpdateList.php','EOUpdateWindow','height=600,width=800,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no');">
					<br><font size=2>Last updated on <?php echo date("M d, Y", strtotime(GetEODate())); ?></font>

					<br>
					<br>

					<input type="button" value="Update EO Quantities" onClick="window.open('EO_UpdateQty.php','EOQtyWindow','height=600,width=800,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no');">
					<br><font size=2>Last updated on <?php echo date("M d, Y", strtotime(GetEOQtyDate())); ?></font>
				</form>

				</center>

				<br>
				<hr>

				<iframe id="EOFrame" src="EO_Browse.php?" border='0' frameborder='0' scrolling='auto' width="100%" height="440"></iframe>

				<br>
				<br>

				<center><input type="button" value="Download as CSV File" onclick="window.location='EO_Download.php';"></center>
			</td>
		</tr>
	</table>

</body>
</html>