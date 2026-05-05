<?php

	include 'Common.php';

	/*$MNU = (isset($_GET["MNU"])) ? trim($_GET["MNU"]) : "ALL";
	$MOD = (isset($_GET["MOD"])) ? trim($_GET["MOD"]) : "ALL";
	$STA = (isset($_GET["STA"])) ? trim($_GET["STA"]) : "ALL";
	$CLS = (isset($_GET["CLS"])) ? trim($_GET["CLS"]) : "ALL";
	$REP = (isset($_GET["REP"])) ? trim($_GET["REP"]) : "ALL";
	$PRT = (isset($_GET["PRT"])) ? trim($_GET["PRT"]) : "ALL";
	$TRT = (isset($_GET["TRT"])) ? trim($_GET["TRT"]) : "ALL";
	$TST = (isset($_GET["TST"])) ? trim($_GET["TST"]) : "ALL";
	$MTT = (isset($_GET["MTT"])) ? trim($_GET["MTT"]) : "ALL";
	$STT = (isset($_GET["STT"])) ? trim($_GET["STT"]) : "";
	$END = (isset($_GET["END"])) ? trim($_GET["END"]) : "";*/

	$CurrentPage = (isset($_GET["P"])) ? $_GET["P"] : 1;

	ConnectDB_ODBC($link);

	$ResultCount = GetEOCount($link);

	CloseDB_ODBC($link);

	$PageCounter = GeneratePageCounter($CurrentPage, $ResultCount, 20, "EO_Browse.php?");

	$width = 75/12;

?>

<html>
<body onLoad="init()">

	<div id="loading" style="position:absolute; width:100%; text-align:center; ">
		<img src="loading.gif" border=0>
	</div>

	<script>
		var ld=(document.all);

		var ns4=document.layers;
		var ns6=document.getElementById&&!document.all;
		var ie4=document.all;

		if (ns4) {
			ld=document.loading;
		}
		else if (ns6) {
			ld=document.getElementById("loading").style;
		}
		else if (ie4) {
			ld=document.all.loading.style;
		}

		function init() {

			if(ns4) {
				ld.visibility="hidden";
			}
			else if (ns6||ie4) {
				ld.display="none";
			}
		}
	</script>

	<form name="EANBrowse" method="post">

		<center><?php echo $PageCounter; ?></center>
		<br>

		<table border="0" cellspace="1" width="100%">

			<tr>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Category</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>AC Type / PN</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>EO</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Rev</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>EO Date</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Classification</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Repair Op</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Parts Req</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Tools Req</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>PB Status</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>MMT Status</i>
					</font>
				</th>
				<th valign="top" width="<?php $width; ?>%">
					<font size="2">
						<i>Trax Status</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i># of Parts</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i>Parts below Req</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i>Parts SLA%</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i># of Tools</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i>Tools below Req</i>
					</font>
				</th>
				<th valign="top" width="50">
					<font size="2">
						<i>Tools SLA%</i>
					</font>
				</th>
			</tr>

			<?php
				ConnectDB_ODBC($link);

				$result = GetEO($CurrentPage, 20, $link);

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

					$DATA = "EO=" . odbc_result($result,"EO_ID") . "&P=" . $CurrentPage;

					$href = "javascript:void(window.open('EO_Update.php?" . $DATA . "','EOWindow','height=600,width=900,left=10,top=10,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no'));";

					$PB_SLA_PERCENT = (odbc_result($result,"PB_SLA_TOTAL") > 0) ? (odbc_result($result,"PB_SLA_TOTAL") - odbc_result($result,"PB_SLA"))/odbc_result($result,"PB_SLA_TOTAL") * 100 : 0;
					$MMT_SLA_PERCENT = (odbc_result($result,"MMT_SLA_TOTAL") > 0) ? (odbc_result($result,"MMT_SLA_TOTAL") - odbc_result($result,"MMT_SLA"))/odbc_result($result,"MMT_SLA_TOTAL") * 100 : 0;

					$EO_TARGET_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_TARGET_DATE")));
					$EO_PB_REVIEW_DATE = date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE"))) == "1970-01-01" ? "" : date("Y-m-d", strtotime(odbc_result($result,"EO_PB_REVIEW_DATE")));

					$EO_NOPARTS = odbc_result($result,"EO_NOPARTS") == 1 ? "Yes" : "No";
					$EO_NOTOOLS = odbc_result($result,"EO_NOTOOLS") == 1 ? "Yes" : "No";
			?>

			<tr>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_CATEGORY"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_CATEGORY") == "AIRCRAFT" ? odbc_result($result,"EO_AC_TYPE") : odbc_result($result,"EO_PN"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_EO"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_REVISION"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo date("Y-m-d", strtotime(odbc_result($result,"EO_CREATE_DATE"))); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_CLASSIFICATION"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_REPAIROP"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $EO_NOPARTS; ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo $EO_NOTOOLS; ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_PB_STATUS"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_MMT_STATUS"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo $BGColor; ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"EO_TRAX_STATUS"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($PB_SLA_PERCENT, $EO_NOPARTS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"PB_SLA_TOTAL"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($PB_SLA_PERCENT, $EO_NOPARTS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"PB_SLA"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($PB_SLA_PERCENT, $EO_NOPARTS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo number_format($PB_SLA_PERCENT, 2); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($MMT_SLA_PERCENT, $EO_NOTOOLS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"MMT_SLA_TOTAL"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($MMT_SLA_PERCENT, $EO_NOTOOLS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo odbc_result($result,"MMT_SLA"); ?></a>
					</font>
				</td>
				<td valign="top" bgcolor="<?php echo GetBGColorPercentage($MMT_SLA_PERCENT, $EO_NOTOOLS, odbc_result($result,"EO_PB_STATUS")); ?>">
					<font size="2">
						<a href="<?php echo $href; ?>"><?php echo number_format($MMT_SLA_PERCENT, 2); ?></a>
					</font>
				</td>				
			</tr>

			<?php
				}
				CloseDB_ODBC($link);
			?>

		</table>
		
		<br>
		<center><?php echo $PageCounter; ?></center>
		
	</form>

</body>
</html>