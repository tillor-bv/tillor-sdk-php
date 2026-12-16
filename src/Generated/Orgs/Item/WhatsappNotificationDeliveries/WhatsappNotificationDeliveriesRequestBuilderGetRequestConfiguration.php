<?php

namespace Tillor\Generated\Orgs\Item\WhatsappNotificationDeliveries;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WhatsappNotificationDeliveriesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WhatsappNotificationDeliveriesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters.
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalMessageId 
     * @param int|null $limit 
     * @param string|null $notificationDeliveryId 
     * @param int|null $page 
     * @param string|null $readAt 
     * @param string|null $readStatus 
     * @param string|null $sentAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @return WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $createdAt = null, ?array $escapedInclude = null, ?string $externalMessageId = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $readAt = null, ?string $readStatus = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null): WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters {
        return new WhatsappNotificationDeliveriesRequestBuilderGetQueryParameters($createdAt, $escapedInclude, $externalMessageId, $limit, $notificationDeliveryId, $page, $readAt, $readStatus, $sentAt, $sortBy, $sortDir, $status, $updatedAt);
    }

}
