<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExternalPatchRequestBody_readAtMember1
*/
class ExternalPatchRequestBody_readAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExternalPatchRequestBody_readAtMember1|null $externalPatchRequestBody_readAtMember1 Composed type representation for type ExternalPatchRequestBody_readAtMember1
    */
    private ?ExternalPatchRequestBody_readAtMember1 $externalPatchRequestBody_readAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPatchRequestBody_readAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPatchRequestBody_readAt {
        $result = new ExternalPatchRequestBody_readAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExternalPatchRequestBodyReadAtMember1(new ExternalPatchRequestBody_readAtMember1());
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
     * Gets the ExternalPatchRequestBody_readAtMember1 property value. Composed type representation for type ExternalPatchRequestBody_readAtMember1
     * @return ExternalPatchRequestBody_readAtMember1|null
    */
    public function getExternalPatchRequestBodyReadAtMember1(): ?ExternalPatchRequestBody_readAtMember1 {
        return $this->externalPatchRequestBody_readAtMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPatchRequestBodyReadAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPatchRequestBodyReadAtMember1());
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
            $writer->writeObjectValue(null, $this->getExternalPatchRequestBodyReadAtMember1());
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
     * Sets the ExternalPatchRequestBody_readAtMember1 property value. Composed type representation for type ExternalPatchRequestBody_readAtMember1
     * @param ExternalPatchRequestBody_readAtMember1|null $value Value to set for the ExternalPatchRequestBody_readAtMember1 property.
    */
    public function setExternalPatchRequestBodyReadAtMember1(?ExternalPatchRequestBody_readAtMember1 $value): void {
        $this->externalPatchRequestBody_readAtMember1 = $value;
    }

}
