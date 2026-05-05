<?php
	include 'Common.php';

	require '../phplot/phplot.php';

	ConnectDB_ODBC($link);

	$result = GetEOSummaryForCleanup($link);

	while (odbc_fetch_row($result)) {

		$data[] = array(odbc_result($result,"EO_STATUS"), odbc_result($result,"EOSTATUS"));
	}

	CloseDB_ODBC($link);

	$plot = new PHPlot(640, 480);
	$plot->SetImageBorderType('plain');

	$plot->SetPlotType('pie');
	$plot->SetDataType('text-data-single');
	$plot->SetDataValues($data);

	$plot->SetDataColors(array('red', 'green', 'blue', 'yellow', 'cyan', 'magenta', 'brown', 'lavender', 'pink', 'gray', 'orange'));

	$plot->SetTitle("Status of EOs for Clean-up (< May 2013)");

	foreach ($data as $row)	$plot->SetLegend(implode(': ', $row));

	$plot->DrawGraph();
?>