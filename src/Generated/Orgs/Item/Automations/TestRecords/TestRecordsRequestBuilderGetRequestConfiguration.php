<?php

namespace Tillor\Generated\Orgs\Item\Automations\TestRecords;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TestRecordsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TestRecordsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TestRecordsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TestRecordsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TestRecordsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TestRecordsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TestRecordsRequestBuilderGetQueryParameters.
     * @param string|null $eventKey 
     * @param string|null $query 
     * @param string|null $root 
     * @return TestRecordsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $eventKey = null, ?string $query = null, ?string $root = null): TestRecordsRequestBuilderGetQueryParameters {
        return new TestRecordsRequestBuilderGetQueryParameters($eventKey, $query, $root);
    }

}
