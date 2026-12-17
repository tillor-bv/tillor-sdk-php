<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceItemWithActionsAndProduct_product_metadata implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle|null $invoiceBundle The invoiceBundle property
    */
    private ?InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle $invoiceBundle = null;
    
    /**
     * Instantiates a new InvoiceItemWithActionsAndProduct_product_metadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithActionsAndProduct_product_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithActionsAndProduct_product_metadata {
        return new InvoiceItemWithActionsAndProduct_product_metadata();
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
            'invoiceBundle' => fn(ParseNode $n) => $o->setInvoiceBundle($n->getObjectValue([InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceBundle property value. The invoiceBundle property
     * @return InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle|null
    */
    public function getInvoiceBundle(): ?InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle {
        return $this->invoiceBundle;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('invoiceBundle', $this->getInvoiceBundle());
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
     * Sets the invoiceBundle property value. The invoiceBundle property
     * @param InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle|null $value Value to set for the invoiceBundle property.
    */
    public function setInvoiceBundle(?InvoiceItemWithActionsAndProduct_product_metadata_invoiceBundle $value): void {
        $this->invoiceBundle = $value;
    }

}
