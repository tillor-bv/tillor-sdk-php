<?php

namespace Tillor\Generated\Orgs\Item\Comments\Pdf;

/**
 * Generates a PDF with organization header, author avatars, and threaded comments for the given entity. Optionally restrict to a single root comment thread via rootCommentId.
*/
class PdfRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $rootCommentId 
    */
    public ?string $rootCommentId = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * Instantiates a new PdfRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $customerId 
     * @param string|null $invoiceId 
     * @param string|null $meterId 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param string|null $reservationId 
     * @param string|null $rootCommentId 
     * @param string|null $taskId 
     * @param string|null $terrainId 
    */
    public function __construct(?string $customerId = null, ?string $invoiceId = null, ?string $meterId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?string $reservationId = null, ?string $rootCommentId = null, ?string $taskId = null, ?string $terrainId = null) {
        $this->customerId = $customerId;
        $this->invoiceId = $invoiceId;
        $this->meterId = $meterId;
        $this->paymentId = $paymentId;
        $this->paymentReportId = $paymentReportId;
        $this->reservationId = $reservationId;
        $this->rootCommentId = $rootCommentId;
        $this->taskId = $taskId;
        $this->terrainId = $terrainId;
    }

}
