<?php
	include 'Common.php';

	$EO = $_GET["EO"];
	$P = $_GET["P"];
	$T = $_GET["T"];

	$SUBMITVARS = "EO=" . $EO . "&P=" . $P . "&T=" . $T;
?>

<html>
<body>

	<form name="PNInsert" method="post" action="PN_Insert_Action.php?<?php echo $SUBMITVARS; ?>">

		<center>

		<table border="1" cellspace="1">

			<tr>
				<th valign="top" width="15">
					<font size="2">
						<i>#</i>
					</font>
				</th>
				<th valign="top">
					<font size="2">
						<i>PN</i>
					</font>
				</th>
				<th valign="top">
					<font size="2">
						<i>Qty Req</i>
					</font>
				</th>
				<th valign="top">
					<font size="2">
						<i>As Required</i>
					</font>
				</th>
			</tr>

			<?php
				$x = 1;
				$PNJAVASCRIPT = "";

				while ($x <= GetListCount()) {
			?>
			<tr>
				<td valign="top">
					<font size="2">
						<center><?php echo $x; ?>.</center>
					</font>
				</td>
				<td valign="top">
					<font size="2">
						<input name="PN[]" id="PN<?php echo $x; ?>">
					</font>
				</td>
				<td valign="top">
					<font size="2">
						<input name="QTY[]" id="QTY<?php echo $x; ?>">
					</font>
				</td>
				<td valign="top">
					<font size="2">
						<select name="AR[]">
							<option value=0>No</option>
							<option value=1>Yes</option>
						</select>
					</font>
				</td>
			</tr>

			<?php
					$PNJAVASCRIPT = $PNJAVASCRIPT . "if (document.getElementById('PN". $x . "').value != \"\" && (isNaN(document.getElementById('QTY". $x . "').value) || document.getElementById('QTY". $x . "').value == \"\" || document.getElementById('QTY". $x . "').value < 1)) errormsg = errormsg + \"Error in values of PN " . $x . ".\\r\\n\";";
					$x++;
				}
			?>

		</table>

		<br>

		<input type="button" value="Add PNs" onclick="CheckValues();">
		<input type="button" value="Cancel" onclick="history.back();">

		</center>

	</form>

</body>

<script type="text/javascript">

	function CheckValues() {

		errormsg = "";
		<?php echo $PNJAVASCRIPT; ?>
		if (errormsg != "") {
			alert(errormsg);
		}
		else {
			document.PNInsert.submit();
		}
	}

</script>

</html>