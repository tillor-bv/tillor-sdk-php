<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item\Invoice;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicePatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $force The force property
    */
    private ?bool $force = null;
    
    /**
     * @var InvoicePatchRequestBody_invoiceId|null $invoiceId The invoiceId property
    */
    private ?InvoicePatchRequestBody_invoiceId $invoiceId = null;
    
    /**
     * Instantiates a new InvoicePatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePatchRequestBody {
        return new InvoicePatchRequestBody();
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
            'force' => fn(ParseNode $n) => $o->setForce($n->getBooleanValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getObjectValue([InvoicePatchRequestBody_invoiceId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the force property value. The force property
     * @return bool|null
    */
    public function getForce(): ?bool {
        return $this->force;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return InvoicePatchRequestBody_invoiceId|null
    */
    public function getInvoiceId(): ?InvoicePatchRequestBody_invoiceId {
        return $this->invoiceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('force', $this->getForce());
        $writer->writeObjectValue('invoiceId', $this->getInvoiceId());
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
     * Sets the force property value. The force property
     * @param bool|null $value Value to set for the force property.
    */
    public function setForce(?bool $value): void {
        $this->force = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param InvoicePatchRequestBody_invoiceId|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?InvoicePatchRequestBody_invoiceId $value): void {
        $this->invoiceId = $value;
    }

}
