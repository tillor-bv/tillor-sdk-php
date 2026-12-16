<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class EmailNotificationDeliveriesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var EmailNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?EmailNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new EmailNotificationDeliveriesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param EmailNotificationDeliveriesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?EmailNotificationDeliveriesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new EmailNotificationDeliveriesRequestBuilderGetQueryParameters.
     * @param string|null $clickedAt 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalId 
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
     * @return EmailNotificationDeliveriesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $clickedAt = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $externalId = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $readAt = null, ?string $readStatus = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null): EmailNotificationDeliveriesRequestBuilderGetQueryParameters {
        return new EmailNotificationDeliveriesRequestBuilderGetQueryParameters($clickedAt, $createdAt, $escapedInclude, $externalId, $limit, $notificationDeliveryId, $page, $readAt, $readStatus, $sentAt, $sortBy, $sortDir, $status, $updatedAt);
    }

}
