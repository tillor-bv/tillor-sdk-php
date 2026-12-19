<?php

namespace Tillor\Generated\Orgs\Item\Webhooks;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WebhooksRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WebhooksRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WebhooksRequestBuilderGetQueryParameters.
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
     * @return WebhooksRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?string $deadLetterId = null, ?bool $enabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasDeadLetters = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoDeadLetters = null, ?bool $hasNoEventLogs = null, ?int $limit = null, ?int $page = null, ?string $search = null, ?string $signingSecretRotatedAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $subscribedEventKeys = null, ?string $updatedAt = null, ?string $url = null): WebhooksRequestBuilderGetQueryParameters {
        return new WebhooksRequestBuilderGetQueryParameters($auditLogId, $createdAt, $deadLetterId, $enabled, $escapedInclude, $eventLogId, $hasAuditLogs, $hasDeadLetters, $hasEventLogs, $hasNoAuditLogs, $hasNoDeadLetters, $hasNoEventLogs, $limit, $page, $search, $signingSecretRotatedAt, $sortBy, $sortDir, $subscribedEventKeys, $updatedAt, $url);
    }

}
