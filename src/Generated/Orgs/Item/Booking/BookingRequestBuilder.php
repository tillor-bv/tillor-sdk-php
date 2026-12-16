<?php

namespace Tillor\Generated\Orgs\Item\Booking;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Booking\Accommodations\AccommodationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Catalog\CatalogRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Closures\ClosuresRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Embed\EmbedRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Extras\ExtrasRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\PromoCodes\PromoCodesRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Rates\RatesRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Requests\RequestsRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Reservations\ReservationsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/booking
*/
class BookingRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The accommodations property
    */
    public function accommodations(): AccommodationsRequestBuilder {
        return new AccommodationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The catalog property
    */
    public function catalog(): CatalogRequestBuilder {
        return new CatalogRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The closures property
    */
    public function closures(): ClosuresRequestBuilder {
        return new ClosuresRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The embed property
    */
    public function embed(): EmbedRequestBuilder {
        return new EmbedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The extras property
    */
    public function extras(): ExtrasRequestBuilder {
        return new ExtrasRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The promoCodes property
    */
    public function promoCodes(): PromoCodesRequestBuilder {
        return new PromoCodesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The rates property
    */
    public function rates(): RatesRequestBuilder {
        return new RatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The requests property
    */
    public function requests(): RequestsRequestBuilder {
        return new RequestsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reservations property
    */
    public function reservations(): ReservationsRequestBuilder {
        return new ReservationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new BookingRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/booking');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
