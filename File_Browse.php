<?php

	include 'Common.php';

	$PRJ_ID = $_GET["PRJID"];

?>

<html>
<body>

	<form name="ProjectUpdate" method="post" action="Projects_Update_Action.php">

		<center>

		<table border="0" cellspace="1" width="100%">
			<tr>
				<th valign="top">
					<font size="3">
						Description
					</font>
				</td>
				<th valign="top">
					<font size="3">
						Type
					</font>
				</td>
				<th valign="top">
					<font size="3">
						Version
					</font>
				</td>
				<th valign="top">
					<font size="3">
						Date
					</font>
				</td>
			</tr>

			<?php

				GetFilesbyFIL_PRJ_ID($PRJ_ID, $result);

				$BGCount=0;

				while ($ResultData = mysqli_fetch_assoc($result)) {

					if ($BGCount % 2 == 0) {
						$BGColor="#FFFFB4";
						$BGCount++;
					}
					else {
						$BGColor="#ADD2D3";
						$BGCount++;
					}

					$href = "javascript:void(window.open('" . $ResultData["FIL_LOCATION"] . "','FileWindow','height=500,width=800,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no'));";
			?>


			<tr>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $ResultData["FIL_DESC"]; ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $ResultData["FIL_TYPE"]; ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $ResultData["FIL_VERSION"]; ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $ResultData["FIL_DATE"]; ?></a>
					</font>
				</td>
			</tr>

			<?php
				}
				mysqli_free_result($result);
			?>

		</table>

		<br>

		<input type="button" value="Cancel" onClick="window.location='Projects_Update.php?PRJID=<?php echo $PRJ_ID; ?>';">
		<input type="button" value="Upload New File" onClick="window.location='File_Upload.php?PRJID=<?php echo $PRJ_ID; ?>';">

		</center>
	</form>

</body>
</html>