<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\ReservationWithCustomer;
use Tillor\Generated\Models\ReservationWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Reservations\Item\Cancel\CancelRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\CheckIn\CheckInRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\CheckOut\CheckOutRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\Extras\ExtrasRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\Group\GroupRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\GuestSegments\GuestSegmentsRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\RevertCancel\RevertCancelRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\RevertCheckIn\RevertCheckInRequestBuilder;
use Tillor\Generated\Orgs\Item\Reservations\Item\RevertCheckOut\RevertCheckOutRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/reservations/{-id}
*/
class ItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The cancel property
    */
    public function cancel(): CancelRequestBuilder {
        return new CancelRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The checkIn property
    */
    public function checkIn(): CheckInRequestBuilder {
        return new CheckInRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The checkOut property
    */
    public function checkOut(): CheckOutRequestBuilder {
        return new CheckOutRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The extras property
    */
    public function extras(): ExtrasRequestBuilder {
        return new ExtrasRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The group property
    */
    public function group(): GroupRequestBuilder {
        return new GroupRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The guestSegments property
    */
    public function guestSegments(): GuestSegmentsRequestBuilder {
        return new GuestSegmentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revertCancel property
    */
    public function revertCancel(): RevertCancelRequestBuilder {
        return new RevertCancelRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revertCheckIn property
    */
    public function revertCheckIn(): RevertCheckInRequestBuilder {
        return new RevertCheckInRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revertCheckOut property
    */
    public function revertCheckOut(): RevertCheckOutRequestBuilder {
        return new RevertCheckOutRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/reservations/{%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Gets a reservation by its ID.
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ReservationWithRelations|null>
     * @throws Exception
    */
    public function get(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ReservationWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Replaces an existing reservation.
     * @param PutRequestBody $body The request body
     * @param ItemRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ReservationWithCustomer|null>
     * @throws Exception
    */
    public function put(PutRequestBody $body, ?ItemRequestBuilderPutRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPutRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ReservationWithCustomer::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Gets a reservation by its ID.
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Replaces an existing reservation.
     * @param PutRequestBody $body The request body
     * @param ItemRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPutRequestInformation(PutRequestBody $body, ?ItemRequestBuilderPutRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PUT;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ItemRequestBuilder {
        return new ItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
