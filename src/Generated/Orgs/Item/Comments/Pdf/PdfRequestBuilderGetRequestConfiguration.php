<?php

namespace Tillor\Generated\Orgs\Item\Comments\Pdf;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PdfRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PdfRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PdfRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PdfRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PdfRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PdfRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PdfRequestBuilderGetQueryParameters.
     * @param string|null $customerId 
     * @param string|null $invoiceId 
     * @param string|null $meterId 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param string|null $reservationId 
     * @param string|null $rootCommentId 
     * @param string|null $taskId 
     * @param string|null $terrainId 
     * @return PdfRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $customerId = null, ?string $invoiceId = null, ?string $meterId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?string $reservationId = null, ?string $rootCommentId = null, ?string $taskId = null, ?string $terrainId = null): PdfRequestBuilderGetQueryParameters {
        return new PdfRequestBuilderGetQueryParameters($customerId, $invoiceId, $meterId, $paymentId, $paymentReportId, $reservationId, $rootCommentId, $taskId, $terrainId);
    }

}
