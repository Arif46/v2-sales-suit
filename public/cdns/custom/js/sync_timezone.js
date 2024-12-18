/* Has dependency on moment js */
$(function(){

	$('.sync_tz_time').each(function(){

		var element=$(this);
		var self_time=element.html();

		if(self_time && moment(self_time).isValid()){

			synced_time=moment.utc(self_time).local().format('hh:mm A');
			element.html(synced_time);
			element.css('visibility', 'visible');

		}

	});

	$('.sync_tz_date').each(function(){

		var element=$(this);
		var self_date=element.html();

		console.log(moment(self_date).isValid());

		if(self_date && moment(self_date).isValid()){

			synced_date=moment.utc(self_date).local().format('DD MMM YYYY');
			element.html(synced_date);
			element.css('visibility', 'visible');

		}

	});

	$('.sync_tz_datetime').each(function(){

		var element=$(this);
		var self_datetime=element.html();

		if(self_datetime && moment(self_datetime).isValid()){

			synced_datetime=moment.utc(self_datetime).local().format('DD MMM YYYY hh:mm A');
			element.html(synced_datetime);
			element.css('visibility', 'visible');

		}

	});

});