<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1, OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2
*/
class OccupationsGetResponse_extendProduct_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1|null $occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1
    */
    private ?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 $occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2|null $occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2
    */
    private ?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 $occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_extendProduct_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_extendProduct_metadata_invoiceBundle_steps {
        $result = new OccupationsGetResponse_extendProduct_metadata_invoiceBundle_steps();
        $result->setOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1(new OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1());
        $result->setOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2(new OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1() !== null || $this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1(), $this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1
     * @return OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1|null
    */
    public function getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1(): ?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 {
        return $this->occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2
     * @return OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2|null
    */
    public function getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2(): ?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 {
        return $this->occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1(), $this->getOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1
     * @param OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1|null $value Value to set for the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember1(?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2
     * @param OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2|null $value Value to set for the OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setOccupationsGetResponseExtendProductMetadataInvoiceBundleStepsMember2(?OccupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->occupationsGetResponse_extendProduct_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
