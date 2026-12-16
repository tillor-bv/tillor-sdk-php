<?php

namespace Tillor\Generated\Orgs\Item\PushNotificationDeliveries;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists push notification deliveries with pagination, filtering, sorting, and includes. Use include for relations.
*/
class PushNotificationDeliveriesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $notificationDeliveryId 
    */
    public ?string $notificationDeliveryId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $sentAt 
    */
    public ?string $sentAt = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $userId 
    */
    public ?string $userId = null;
    
    /**
     * Instantiates a new PushNotificationDeliveriesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $createdAt = null, ?array $escapedInclude = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?string $userId = null) {
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->limit = $limit;
        $this->notificationDeliveryId = $notificationDeliveryId;
        $this->page = $page;
        $this->sentAt = $sentAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
        $this->userId = $userId;
    }

}
