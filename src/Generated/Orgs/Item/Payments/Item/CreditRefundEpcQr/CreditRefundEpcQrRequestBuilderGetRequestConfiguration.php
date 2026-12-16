<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item\CreditRefundEpcQr;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CreditRefundEpcQrRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CreditRefundEpcQrRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CreditRefundEpcQrRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CreditRefundEpcQrRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CreditRefundEpcQrRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CreditRefundEpcQrRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CreditRefundEpcQrRequestBuilderGetQueryParameters.
     * @param string|null $creditInvoiceId 
     * @return CreditRefundEpcQrRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $creditInvoiceId = null): CreditRefundEpcQrRequestBuilderGetQueryParameters {
        return new CreditRefundEpcQrRequestBuilderGetQueryParameters($creditInvoiceId);
    }

}
