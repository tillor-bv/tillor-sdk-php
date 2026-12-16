<?php

namespace Tillor\Generated\Translations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TranslationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TranslationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TranslationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TranslationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TranslationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TranslationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TranslationsRequestBuilderGetQueryParameters.
     * @param GetLocaleQueryParameterType|null $locale 
     * @param string|null $path 
     * @return TranslationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetLocaleQueryParameterType $locale = null, ?string $path = null): TranslationsRequestBuilderGetQueryParameters {
        return new TranslationsRequestBuilderGetQueryParameters($locale, $path);
    }

}
