<?php
	include 'Common.php';

	require '../phplot/phplot.php';

	ConnectDB_ODBC($link);

	$result = GetEOSummaryForReviewSLA($link);

	while (odbc_fetch_row($result)) {

		$data[] = array(odbc_result($result,"CATEGORY"), odbc_result($result,"CATEGORYCOUNT"));
	}

	CloseDB_ODBC($link);

	$plot = new PHPlot(640, 480);
	$plot->SetImageBorderType('plain');

	$plot->SetPlotType('pie');
	$plot->SetDataType('text-data-single');
	$plot->SetDataValues($data);

	$plot->SetDataColors(array('red', 'green', 'blue', 'yellow', 'cyan', 'magenta', 'brown', 'lavender', 'pink', 'gray', 'orange'));

	$plot->SetTitle("SLA of EOs for Review (> May 2013)");

	foreach ($data as $row)	$plot->SetLegend(implode(': ', $row));

	$plot->DrawGraph();
?>