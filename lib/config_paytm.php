<?php
// Sandbox wallet integration only. Supply environment variables outside the repository.
define('PAYTM_ENVIRONMENT', 'TEST');
define('PAYTM_MERCHANT_KEY', getenv('FOOD_PAYTM_KEY'));
define('PAYTM_MERCHANT_MID', getenv('FOOD_PAYTM_MID'));
define('PAYTM_MERCHANT_WEBSITE', getenv('FOOD_PAYTM_WEBSITE') ?: 'WEBSTAGING');
if (!PAYTM_MERCHANT_KEY || !PAYTM_MERCHANT_MID) {
    http_response_code(503);
    exit('Payment gateway is not configured.');
}

$PAYTM_STATUS_QUERY_NEW_URL='https://securegw-stage.paytm.in/merchant-status/getTxnStatus';
$PAYTM_TXN_URL='https://securegw-stage.paytm.in/theia/processTransaction';
if (PAYTM_ENVIRONMENT == 'PROD') {
	$PAYTM_STATUS_QUERY_NEW_URL='https://securegw.paytm.in/merchant-status/getTxnStatus';
	$PAYTM_TXN_URL='https://securegw.paytm.in/theia/processTransaction';
}

define('PAYTM_REFUND_URL', '');
define('PAYTM_STATUS_QUERY_URL', $PAYTM_STATUS_QUERY_NEW_URL);
define('PAYTM_STATUS_QUERY_NEW_URL', $PAYTM_STATUS_QUERY_NEW_URL);
define('PAYTM_TXN_URL', $PAYTM_TXN_URL);
?>
