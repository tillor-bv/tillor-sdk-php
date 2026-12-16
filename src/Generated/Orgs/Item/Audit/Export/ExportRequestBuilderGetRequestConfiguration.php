<?php

namespace Tillor\Generated\Orgs\Item\Audit\Export;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExportRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExportRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExportRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExportRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExportRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExportRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExportRequestBuilderGetQueryParameters.
     * @param GetFormatQueryParameterType|null $format 
     * @param DateTime|null $from 
     * @param DateTime|null $to 
     * @return ExportRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetFormatQueryParameterType $format = null, ?DateTime $from = null, ?DateTime $to = null): ExportRequestBuilderGetQueryParameters {
        return new ExportRequestBuilderGetQueryParameters($format, $from, $to);
    }

}
