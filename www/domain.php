<?php
domain::add('movements/joyfulearth', __DIR__, domain::OnlyThis, new domain([
		'folder' => 'movements/joyfulearth/',
		'heading' => 'JoyfulEarth.org',
		'local' => 'http://localhost/movements/joyfulearth/%subfol%/%site%/',
		'live' => 'https://joy.amadeusweb.in/%subfol%/%site%/',
		'local-base' => 'http://localhost/movements/joyfulearth/%subfol%/',
		'live-base' => 'https://joy.amadeusweb.in/%subfol%/',
	],
	['%folder%www', '%folder%movements/joyism', '%folder%places/india'],
	[
		'movements',
		/*TODO: support multiple - like aztras/business
		'people',
		*/
		'places',
	],
));
