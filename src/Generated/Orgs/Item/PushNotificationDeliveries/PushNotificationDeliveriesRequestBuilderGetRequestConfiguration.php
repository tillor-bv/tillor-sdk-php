<?php

namespace Tillor\Generated\Orgs\Item\PushNotificationDeliveries;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PushNotificationDeliveriesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PushNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PushNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PushNotificationDeliveriesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PushNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PushNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PushNotificationDeliveriesRequestBuilderGetQueryParameters.
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param int|null $limit 
     * @param string|null $notificationDeliveryId 
     * @param int|null $page 
     * @param string|null $sentAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @param string|null $userId 
     * @return PushNotificationDeliveriesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $createdAt = null, ?array $escapedInclude = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?string $userId = null): PushNotificationDeliveriesRequestBuilderGetQueryParameters {
        return new PushNotificationDeliveriesRequestBuilderGetQueryParameters($createdAt, $escapedInclude, $limit, $notificationDeliveryId, $page, $sentAt, $sortBy, $sortDir, $status, $updatedAt, $userId);
    }

}
