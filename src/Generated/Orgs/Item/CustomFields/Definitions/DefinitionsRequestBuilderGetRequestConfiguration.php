<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class DefinitionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var DefinitionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?DefinitionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new DefinitionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param DefinitionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?DefinitionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new DefinitionsRequestBuilderGetQueryParameters.
     * @param GetEntityQueryParameterType|null $entity 
     * @param GetScopeQueryParameterType|null $scope 
     * @return DefinitionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetEntityQueryParameterType $entity = null, ?GetScopeQueryParameterType $scope = null): DefinitionsRequestBuilderGetQueryParameters {
        return new DefinitionsRequestBuilderGetQueryParameters($entity, $scope);
    }

}
