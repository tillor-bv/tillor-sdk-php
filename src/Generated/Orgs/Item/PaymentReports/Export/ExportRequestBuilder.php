<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Export;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\PaymentReports\Export\Monthly\MonthlyRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payment-reports/export
*/
class ExportRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The monthly property
    */
    public function monthly(): MonthlyRequestBuilder {
        return new MonthlyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ExportRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payment-reports/export');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
