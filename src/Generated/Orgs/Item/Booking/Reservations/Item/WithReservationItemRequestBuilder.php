<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Booking\Reservations\Item\InvoiceAdjustment\InvoiceAdjustmentRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Invoice\InvoiceRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode\PromoCodeRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote\QuoteRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/booking/reservations/{reservationId}
*/
class WithReservationItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The invoice property
    */
    public function invoice(): InvoiceRequestBuilder {
        return new InvoiceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoiceAdjustment property
    */
    public function invoiceAdjustment(): InvoiceAdjustmentRequestBuilder {
        return new InvoiceAdjustmentRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The promoCode property
    */
    public function promoCode(): PromoCodeRequestBuilder {
        return new PromoCodeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The quote property
    */
    public function quote(): QuoteRequestBuilder {
        return new QuoteRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithReservationItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/booking/reservations/{reservationId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
