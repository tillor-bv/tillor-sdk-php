<?php

namespace Tillor\Generated\Orgs\Item\Terminals\Payments;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Terminals\Payments\Item\WithPaymentItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/terminals/payments
*/
class PaymentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.terminals.payments.item collection
     * @param string $paymentId Unique identifier of the item
     * @return WithPaymentItemRequestBuilder
    */
    public function byPaymentId(string $paymentId): WithPaymentItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['paymentId'] = $paymentId;
        return new WithPaymentItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PaymentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/terminals/payments');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
