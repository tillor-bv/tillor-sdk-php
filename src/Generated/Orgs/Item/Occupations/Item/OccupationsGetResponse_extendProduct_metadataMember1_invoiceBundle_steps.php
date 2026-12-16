<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1, OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2
*/
class OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1|null $occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 $occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2|null $occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 $occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_steps {
        $result = new OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_steps();
        $result->setOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1(new OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1());
        $result->setOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2(new OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1(), $this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1
     * @return OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1(): ?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2
     * @return OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2(): ?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1(), $this->getOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1
     * @param OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember1(?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2
     * @param OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataMember1InvoiceBundleStepsMember2(?OccupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->occupationsGetResponse_extendProduct_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
