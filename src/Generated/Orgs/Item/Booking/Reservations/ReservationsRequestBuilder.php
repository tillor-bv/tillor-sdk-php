<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Booking\Reservations\Item\WithReservationItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/booking/reservations
*/
class ReservationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.booking.reservations.item collection
     * @param string $reservationId Unique identifier of the item
     * @return WithReservationItemRequestBuilder
    */
    public function byReservationId(string $reservationId): WithReservationItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['reservationId'] = $reservationId;
        return new WithReservationItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ReservationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/booking/reservations');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
