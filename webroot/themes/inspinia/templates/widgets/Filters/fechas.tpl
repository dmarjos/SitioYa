<div class="text-right">
	<input type="text" class="btn btn-white" style="margin-top:10px;" id="select-range" value="{$startRange} - {$endRange}">
</div>
<form id="apply-date-range" method="post" action="{Configure::read('PHP_SELF')}">
<input type="hidden" name="fromDate" value="{$startRange}" id="fromDate"/>
<input type="hidden" name="toDate" value="{$endRange}" id="toDate"/>
</form>
<script type="text/javascript">
$(document).ready(function() {
	ranges={
		"{t key='dates.today'}": [
			"{date("d/m/Y\TH:i:s.\Z",time())}",
			"{date("d/m/Y\T00:00:00.000\Z",time())}"
		],
        "{t key='dates.yesterday'}": [
			"{date("d/m/Y\T00:00:00.000\Z",time()-(24*3600))}",
			"{date("d/m/Y\T00:00:00.000\Z",time()-(24*3600))}"
        ],
        "{t key='dates.last_7_days'}": [
        	"{date("d/m/Y\T00:00:00.000\Z",time()-(7*24*3600))}",
        	"{date("d/m/Y\T00:00:00.000\Z",time())}"
        ],
        "{t key='dates.last_30_days'}": [
        	"{date("d/m/Y\T00:00:00.000\Z",time()-(30*24*3600))}",
        	"{date("d/m/Y\T00:00:00.000\Z",time())}"
        ],
        "{t key='dates.this_month'}": [
        	"{date("01/m/Y\T00:00:00.000\Z",time())}",
        	"{date("d/m/Y\T00:00:00.000\Z",time())}"
        ],
	};
});
</script>
