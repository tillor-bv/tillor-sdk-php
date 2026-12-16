<?php

namespace Tillor\Generated\Orgs\Item\SmsNotificationDeliveries;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SmsNotificationDeliveriesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SmsNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SmsNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SmsNotificationDeliveriesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SmsNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SmsNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SmsNotificationDeliveriesRequestBuilderGetQueryParameters.
     * @param string|null $clickedAt 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalId 
     * @param int|null $limit 
     * @param string|null $notificationDeliveryId 
     * @param int|null $page 
     * @param string|null $sentAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @return SmsNotificationDeliveriesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $clickedAt = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $externalId = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null): SmsNotificationDeliveriesRequestBuilderGetQueryParameters {
        return new SmsNotificationDeliveriesRequestBuilderGetQueryParameters($clickedAt, $createdAt, $escapedInclude, $externalId, $limit, $notificationDeliveryId, $page, $sentAt, $sortBy, $sortDir, $status, $updatedAt);
    }

}
