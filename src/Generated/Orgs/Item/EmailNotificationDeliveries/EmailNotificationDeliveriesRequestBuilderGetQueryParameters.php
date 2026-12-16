<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists email notification deliveries with pagination, filtering, sorting, and includes. Use include for relations.
*/
class EmailNotificationDeliveriesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $clickedAt 
    */
    public ?string $clickedAt = null;
    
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
     * @var string|null $externalId 
    */
    public ?string $externalId = null;
    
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
     * @var string|null $readAt 
    */
    public ?string $readAt = null;
    
    /**
     * @var string|null $readStatus 
    */
    public ?string $readStatus = null;
    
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
     * Instantiates a new EmailNotificationDeliveriesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $clickedAt = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $externalId = null, ?int $limit = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $readAt = null, ?string $readStatus = null, ?string $sentAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null) {
        $this->clickedAt = $clickedAt;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->externalId = $externalId;
        $this->limit = $limit;
        $this->notificationDeliveryId = $notificationDeliveryId;
        $this->page = $page;
        $this->readAt = $readAt;
        $this->readStatus = $readStatus;
        $this->sentAt = $sentAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
    }

}
