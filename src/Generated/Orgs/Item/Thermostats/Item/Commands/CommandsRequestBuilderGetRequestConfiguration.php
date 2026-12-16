<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CommandsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CommandsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CommandsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CommandsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CommandsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CommandsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CommandsRequestBuilderGetQueryParameters.
     * @param float|null $attempts 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $evidence 
     * @param string|null $finishedAt 
     * @param string|null $firstSentAt 
     * @param string|null $kind 
     * @param string|null $lastError 
     * @param string|null $lastSentAt 
     * @param int|null $limit 
     * @param string|null $nextAttemptAt 
     * @param int|null $page 
     * @param string|null $parameters 
     * @param string|null $payload 
     * @param string|null $settingKey 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $type 
     * @return CommandsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $attempts = null, ?string $createdAt = null, ?string $createdById = null, ?array $escapedInclude = null, ?string $evidence = null, ?string $finishedAt = null, ?string $firstSentAt = null, ?string $kind = null, ?string $lastError = null, ?string $lastSentAt = null, ?int $limit = null, ?string $nextAttemptAt = null, ?int $page = null, ?string $parameters = null, ?string $payload = null, ?string $settingKey = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $type = null): CommandsRequestBuilderGetQueryParameters {
        return new CommandsRequestBuilderGetQueryParameters($attempts, $createdAt, $createdById, $escapedInclude, $evidence, $finishedAt, $firstSentAt, $kind, $lastError, $lastSentAt, $limit, $nextAttemptAt, $page, $parameters, $payload, $settingKey, $sortBy, $sortDir, $status, $type);
    }

}
