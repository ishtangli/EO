<?php
	include 'Common.php';
?>

<html>

<script language="JavaScript" src="calendar_db.js"></script>
<link rel="stylesheet" href="calendar.css">

<title>
	EO
</title>
<body>

	<table border="1" width="1024">
		<tr>
			<td valign="top">
				<?php include 'Menu.php'; ?>
			</td>
		</tr>
		<tr>
			<td valign="top">

				<img src="EO_Summary_Status_Graph.php"></img>

				<br>

				<img src="EO_Summary_Cleanup_Graph.php"></img>

				<br>

				<img src="EO_Summary_Review_Graph.php"></img>

				<br>

				<img src="EO_Summary_Review_SLA_Graph.php"></img>
			</td>
		</tr>
	</table>

</body>
</html>