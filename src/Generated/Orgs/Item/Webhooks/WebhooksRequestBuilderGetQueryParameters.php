<?php

namespace Tillor\Generated\Orgs\Item\Webhooks;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists webhooks for the organization. `signingSecret` holds only its last four characters; the full secret is returned by Create Webhook and Rotate Webhook Signing Secret.
*/
class WebhooksRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $deadLetterId 
    */
    public ?string $deadLetterId = null;
    
    /**
     * @var bool|null $enabled 
    */
    public ?bool $enabled = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasDeadLetters 
    */
    public ?bool $hasDeadLetters = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoDeadLetters 
    */
    public ?bool $hasNoDeadLetters = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $signingSecretRotatedAt 
    */
    public ?string $signingSecretRotatedAt = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $subscribedEventKeys 
    */
    public ?string $subscribedEventKeys = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $url 
    */
    public ?string $url = null;
    
    /**
     * Instantiates a new WebhooksRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $deadLetterId 
     * @param bool|null $enabled 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasDeadLetters 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoDeadLetters 
     * @param bool|null $hasNoEventLogs 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $search 
     * @param string|null $signingSecretRotatedAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $subscribedEventKeys 
     * @param string|null $updatedAt 
     * @param string|null $url 
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?string $deadLetterId = null, ?bool $enabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasDeadLetters = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoDeadLetters = null, ?bool $hasNoEventLogs = null, ?int $limit = null, ?int $page = null, ?string $search = null, ?string $signingSecretRotatedAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $subscribedEventKeys = null, ?string $updatedAt = null, ?string $url = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->deadLetterId = $deadLetterId;
        $this->enabled = $enabled;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasDeadLetters = $hasDeadLetters;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoDeadLetters = $hasNoDeadLetters;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->limit = $limit;
        $this->page = $page;
        $this->search = $search;
        $this->signingSecretRotatedAt = $signingSecretRotatedAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->subscribedEventKeys = $subscribedEventKeys;
        $this->updatedAt = $updatedAt;
        $this->url = $url;
    }

}
