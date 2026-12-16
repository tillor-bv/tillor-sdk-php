<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\InvoiceWithItems;

class TopUpPostResponseMember2 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceWithItems|null $invoice The invoice property
    */
    private ?InvoiceWithItems $invoice = null;
    
    /**
     * @var string|null $paymentLink The paymentLink property
    */
    private ?string $paymentLink = null;
    
    /**
     * Instantiates a new TopUpPostResponseMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TopUpPostResponseMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TopUpPostResponseMember2 {
        return new TopUpPostResponseMember2();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([InvoiceWithItems::class, 'createFromDiscriminatorValue'])),
            'paymentLink' => fn(ParseNode $n) => $o->setPaymentLink($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoice property value. The invoice property
     * @return InvoiceWithItems|null
    */
    public function getInvoice(): ?InvoiceWithItems {
        return $this->invoice;
    }

    /**
     * Gets the paymentLink property value. The paymentLink property
     * @return string|null
    */
    public function getPaymentLink(): ?string {
        return $this->paymentLink;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('paymentLink', $this->getPaymentLink());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the invoice property value. The invoice property
     * @param InvoiceWithItems|null $value Value to set for the invoice property.
    */
    public function setInvoice(?InvoiceWithItems $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the paymentLink property value. The paymentLink property
     * @param string|null $value Value to set for the paymentLink property.
    */
    public function setPaymentLink(?string $value): void {
        $this->paymentLink = $value;
    }

}
