@extends('layouts.app')

@section('content')
<div id="webix_calendar" style="width:100%;height:500px;"></div>
<script src="https://cdn.webix.com/edge/webix.js"></script>
<link rel="stylesheet" href="https://cdn.webix.com/edge/webix.css">
<script type="text/javascript">
	webix.ui({
		view: "calendar",
		id: "calendar1",
		container: "webix_calendar",
		events: webix.Date.isHoliday,
		width: 1400,
		height: 700,
		weekNumber: true,
		events: function(date){
			// custom event logic, e.g. highlight certain dates
			// return true to mark as event
			return false;
		},
		on:{
			onDateClick:function(date){
				webix.message("Tanggal dipilih: " + webix.Date.dateToStr("%d-%m-%Y")(date));
			}
		}
	});
</script>
@endsection
