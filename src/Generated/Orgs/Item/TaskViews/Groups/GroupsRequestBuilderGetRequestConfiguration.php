<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Groups;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class GroupsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var GroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?GroupsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new GroupsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param GroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?GroupsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new GroupsRequestBuilderGetQueryParameters.
     * @param string|null $definition 
     * @param DateTime|null $dueFrom 
     * @param DateTime|null $dueTo 
     * @param string|null $groupKey 
     * @param bool|null $includeTaskPool 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $poolSearch 
     * @param string|null $search 
     * @param string|null $viewId 
     * @return GroupsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $definition = null, ?DateTime $dueFrom = null, ?DateTime $dueTo = null, ?string $groupKey = null, ?bool $includeTaskPool = null, ?int $limit = null, ?int $page = null, ?string $poolSearch = null, ?string $search = null, ?string $viewId = null): GroupsRequestBuilderGetQueryParameters {
        return new GroupsRequestBuilderGetQueryParameters($definition, $dueFrom, $dueTo, $groupKey, $includeTaskPool, $limit, $page, $poolSearch, $search, $viewId);
    }

}
