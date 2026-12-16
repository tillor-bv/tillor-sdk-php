<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExternalPatchRequestBody_clickedAtMember1
*/
class ExternalPatchRequestBody_clickedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExternalPatchRequestBody_clickedAtMember1|null $externalPatchRequestBody_clickedAtMember1 Composed type representation for type ExternalPatchRequestBody_clickedAtMember1
    */
    private ?ExternalPatchRequestBody_clickedAtMember1 $externalPatchRequestBody_clickedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPatchRequestBody_clickedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPatchRequestBody_clickedAt {
        $result = new ExternalPatchRequestBody_clickedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExternalPatchRequestBodyClickedAtMember1(new ExternalPatchRequestBody_clickedAtMember1());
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
     * Gets the ExternalPatchRequestBody_clickedAtMember1 property value. Composed type representation for type ExternalPatchRequestBody_clickedAtMember1
     * @return ExternalPatchRequestBody_clickedAtMember1|null
    */
    public function getExternalPatchRequestBodyClickedAtMember1(): ?ExternalPatchRequestBody_clickedAtMember1 {
        return $this->externalPatchRequestBody_clickedAtMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPatchRequestBodyClickedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPatchRequestBodyClickedAtMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getExternalPatchRequestBodyClickedAtMember1());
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
     * Sets the ExternalPatchRequestBody_clickedAtMember1 property value. Composed type representation for type ExternalPatchRequestBody_clickedAtMember1
     * @param ExternalPatchRequestBody_clickedAtMember1|null $value Value to set for the ExternalPatchRequestBody_clickedAtMember1 property.
    */
    public function setExternalPatchRequestBodyClickedAtMember1(?ExternalPatchRequestBody_clickedAtMember1 $value): void {
        $this->externalPatchRequestBody_clickedAtMember1 = $value;
    }

}
