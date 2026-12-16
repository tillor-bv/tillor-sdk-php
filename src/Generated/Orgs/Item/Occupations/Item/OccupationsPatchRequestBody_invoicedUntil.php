<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, OccupationsPatchRequestBody_invoicedUntilMember1
*/
class OccupationsPatchRequestBody_invoicedUntil implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var OccupationsPatchRequestBody_invoicedUntilMember1|null $occupationsPatchRequestBody_invoicedUntilMember1 Composed type representation for type OccupationsPatchRequestBody_invoicedUntilMember1
    */
    private ?OccupationsPatchRequestBody_invoicedUntilMember1 $occupationsPatchRequestBody_invoicedUntilMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_invoicedUntil
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_invoicedUntil {
        $result = new OccupationsPatchRequestBody_invoicedUntil();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setOccupationsPatchRequestBodyInvoicedUntilMember1(new OccupationsPatchRequestBody_invoicedUntilMember1());
        }
        return $result;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsPatchRequestBodyInvoicedUntilMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyInvoicedUntilMember1());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_invoicedUntilMember1 property value. Composed type representation for type OccupationsPatchRequestBody_invoicedUntilMember1
     * @return OccupationsPatchRequestBody_invoicedUntilMember1|null
    */
    public function getOccupationsPatchRequestBodyInvoicedUntilMember1(): ?OccupationsPatchRequestBody_invoicedUntilMember1 {
        return $this->occupationsPatchRequestBody_invoicedUntilMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyInvoicedUntilMember1());
        }
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

    /**
     * Sets the OccupationsPatchRequestBody_invoicedUntilMember1 property value. Composed type representation for type OccupationsPatchRequestBody_invoicedUntilMember1
     * @param OccupationsPatchRequestBody_invoicedUntilMember1|null $value Value to set for the OccupationsPatchRequestBody_invoicedUntilMember1 property.
    */
    public function setOccupationsPatchRequestBodyInvoicedUntilMember1(?OccupationsPatchRequestBody_invoicedUntilMember1 $value): void {
        $this->occupationsPatchRequestBody_invoicedUntilMember1 = $value;
    }

}
