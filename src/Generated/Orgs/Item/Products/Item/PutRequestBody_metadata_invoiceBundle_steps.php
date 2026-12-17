<?php

namespace Tillor\Generated\Orgs\Item\Products\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PutRequestBody_metadata_invoiceBundle_stepsMember1, PutRequestBody_metadata_invoiceBundle_stepsMember2
*/
class PutRequestBody_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var PutRequestBody_metadata_invoiceBundle_stepsMember1|null $putRequestBody_metadata_invoiceBundle_stepsMember1 Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember1
    */
    private ?PutRequestBody_metadata_invoiceBundle_stepsMember1 $putRequestBody_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var PutRequestBody_metadata_invoiceBundle_stepsMember2|null $putRequestBody_metadata_invoiceBundle_stepsMember2 Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember2
    */
    private ?PutRequestBody_metadata_invoiceBundle_stepsMember2 $putRequestBody_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_metadata_invoiceBundle_steps {
        $result = new PutRequestBody_metadata_invoiceBundle_steps();
        $result->setPutRequestBodyMetadataInvoiceBundleStepsMember1(new PutRequestBody_metadata_invoiceBundle_stepsMember1());
        $result->setPutRequestBodyMetadataInvoiceBundleStepsMember2(new PutRequestBody_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPutRequestBodyMetadataInvoiceBundleStepsMember1() !== null || $this->getPutRequestBodyMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPutRequestBodyMetadataInvoiceBundleStepsMember1(), $this->getPutRequestBodyMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the PutRequestBody_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember1
     * @return PutRequestBody_metadata_invoiceBundle_stepsMember1|null
    */
    public function getPutRequestBodyMetadataInvoiceBundleStepsMember1(): ?PutRequestBody_metadata_invoiceBundle_stepsMember1 {
        return $this->putRequestBody_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the PutRequestBody_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember2
     * @return PutRequestBody_metadata_invoiceBundle_stepsMember2|null
    */
    public function getPutRequestBodyMetadataInvoiceBundleStepsMember2(): ?PutRequestBody_metadata_invoiceBundle_stepsMember2 {
        return $this->putRequestBody_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPutRequestBodyMetadataInvoiceBundleStepsMember1(), $this->getPutRequestBodyMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the PutRequestBody_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember1
     * @param PutRequestBody_metadata_invoiceBundle_stepsMember1|null $value Value to set for the PutRequestBody_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setPutRequestBodyMetadataInvoiceBundleStepsMember1(?PutRequestBody_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->putRequestBody_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the PutRequestBody_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type PutRequestBody_metadata_invoiceBundle_stepsMember2
     * @param PutRequestBody_metadata_invoiceBundle_stepsMember2|null $value Value to set for the PutRequestBody_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setPutRequestBodyMetadataInvoiceBundleStepsMember2(?PutRequestBody_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->putRequestBody_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
