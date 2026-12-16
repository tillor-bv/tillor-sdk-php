<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Available;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AvailableRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AvailableRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AvailableRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AvailableRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AvailableRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AvailableRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AvailableRequestBuilderGetQueryParameters.
     * @param bool|null $bookable 
     * @param DateTime|null $checkIn 
     * @param DateTime|null $checkOut 
     * @param string|null $excludeReservationId 
     * @param bool|null $includeOccupied 
     * @param bool|null $includeReserved 
     * @return AvailableRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $bookable = null, ?DateTime $checkIn = null, ?DateTime $checkOut = null, ?string $excludeReservationId = null, ?bool $includeOccupied = null, ?bool $includeReserved = null): AvailableRequestBuilderGetQueryParameters {
        return new AvailableRequestBuilderGetQueryParameters($bookable, $checkIn, $checkOut, $excludeReservationId, $includeOccupied, $includeReserved);
    }

}
