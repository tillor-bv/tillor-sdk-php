<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Reservations;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\ReservationWithRelationsPage;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/customers/{customer-id}/reservations
*/
class ReservationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new ReservationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/customers/{customer%2Did}/reservations{?accessMethodId*,allowOnlinePayments*,arrivalReminderSentAt*,auditLogId*,balanceReminderSentAt*,bookingReference*,bookingSnapshot*,canceledAt*,checkIn*,checkOut*,checkedInAt*,checkedOutAt*,checkoutFollowUpSentAt*,commentId*,createdAt*,customFields*,displayId*,eventLogId*,extraId*,guestSegmentId*,hasAccessMethods*,hasAuditLogs*,hasComments*,hasEventLogs*,hasExtras*,hasGuestSegments*,hasInvoice*,hasInvoiceItems*,hasNoAccessMethods*,hasNoAuditLogs*,hasNoComments*,hasNoEventLogs*,hasNoExtras*,hasNoGuestSegments*,hasNoInvoice*,hasNoInvoiceItems*,hasNoOccupations*,hasNoPreferredTerrain*,hasNoReservationGroup*,hasNoTasks*,hasOccupations*,hasPreferredTerrain*,hasReservationGroup*,hasTasks*,holdExpiresAt*,include*,invoiceId*,invoiceItemId*,licensePlates*,limit*,mapUpcomingHorizonDays*,mapViewOn*,note*,numberOfAdults*,numberOfAnimals*,numberOfChildren*,numberOfToddlers*,occupationId*,page*,paidUntil*,pendingPaymentMailSentAt*,preferredTerrainId*,reservationGroupId*,sendConfirmationEmails*,sortBy*,sortDir*,source*,status*,taskId*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists reservations for a customer with pagination, filtering, and sorting.
     * @param ReservationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ReservationWithRelationsPage|null>
     * @throws Exception
    */
    public function get(?ReservationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [ReservationWithRelationsPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists reservations for a customer with pagination, filtering, and sorting.
     * @param ReservationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ReservationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ReservationsRequestBuilder
    */
    public function withUrl(string $rawUrl): ReservationsRequestBuilder {
        return new ReservationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
