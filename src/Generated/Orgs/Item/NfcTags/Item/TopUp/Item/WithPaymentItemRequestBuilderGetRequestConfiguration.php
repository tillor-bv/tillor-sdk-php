<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithPaymentItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithPaymentItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithPaymentItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithPaymentItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithPaymentItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithPaymentItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithPaymentItemRequestBuilderGetQueryParameters.
     * @param string|null $verificationCode 
     * @return WithPaymentItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $verificationCode = null): WithPaymentItemRequestBuilderGetQueryParameters {
        return new WithPaymentItemRequestBuilderGetQueryParameters($verificationCode);
    }

}
