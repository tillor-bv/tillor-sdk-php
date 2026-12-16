<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item\CreditRefundEpcQr;

/**
 * Builds an EPC QR code that pays a booked credit note of the same customer back to the IBAN of this bank transfer. The structured communication is the credit note's, so the outgoing transfer can be matched when the bank syncs it.
*/
class CreditRefundEpcQrRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $creditInvoiceId 
    */
    public ?string $creditInvoiceId = null;
    
    /**
     * Instantiates a new CreditRefundEpcQrRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $creditInvoiceId 
    */
    public function __construct(?string $creditInvoiceId = null) {
        $this->creditInvoiceId = $creditInvoiceId;
    }

}
