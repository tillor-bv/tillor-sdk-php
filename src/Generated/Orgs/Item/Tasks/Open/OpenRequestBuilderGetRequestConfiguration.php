<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Open;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class OpenRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var OpenRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?OpenRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new OpenRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param OpenRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?OpenRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new OpenRequestBuilderGetQueryParameters.
     * @param string|null $customerId 
     * @param string|null $invoiceId 
     * @param string|null $meterId 
     * @param string|null $productId 
     * @param string|null $reservationId 
     * @param string|null $terrainId 
     * @return OpenRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $customerId = null, ?string $invoiceId = null, ?string $meterId = null, ?string $productId = null, ?string $reservationId = null, ?string $terrainId = null): OpenRequestBuilderGetQueryParameters {
        return new OpenRequestBuilderGetQueryParameters($customerId, $invoiceId, $meterId, $productId, $reservationId, $terrainId);
    }

}
