<?php
variables([
	VARLinkToSectionHome => true,
	VARLinkToNodeHome => true,
	VARLinkToSubnodeHome => true,
	VAREmail => 'actionparty.in@gmail.com',
	VARPhone => $ph = '+91-94444-84517',
	VARWhatsapp => whatsapp_clean($ph),
]);
//addStyle('styles');

function site_before_render() {
	autosetPageMenu([VARDontOverwriteLogo => true]);
}
