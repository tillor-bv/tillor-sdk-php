<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExternalPostRequestBody_clickedAtMember1
*/
class ExternalPostRequestBody_clickedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExternalPostRequestBody_clickedAtMember1|null $externalPostRequestBody_clickedAtMember1 Composed type representation for type ExternalPostRequestBody_clickedAtMember1
    */
    private ?ExternalPostRequestBody_clickedAtMember1 $externalPostRequestBody_clickedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPostRequestBody_clickedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPostRequestBody_clickedAt {
        $result = new ExternalPostRequestBody_clickedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExternalPostRequestBodyClickedAtMember1(new ExternalPostRequestBody_clickedAtMember1());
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
     * Gets the externalPostRequestBody_clickedAtMember1 property value. Composed type representation for type ExternalPostRequestBody_clickedAtMember1
     * @return ExternalPostRequestBody_clickedAtMember1|null
    */
    public function getExternalPostRequestBodyClickedAtMember1(): ?ExternalPostRequestBody_clickedAtMember1 {
        return $this->externalPostRequestBody_clickedAtMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPostRequestBodyClickedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPostRequestBodyClickedAtMember1());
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
            $writer->writeObjectValue(null, $this->getExternalPostRequestBodyClickedAtMember1());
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
     * Sets the externalPostRequestBody_clickedAtMember1 property value. Composed type representation for type ExternalPostRequestBody_clickedAtMember1
     * @param ExternalPostRequestBody_clickedAtMember1|null $value Value to set for the externalPostRequestBody_clickedAtMember1 property.
    */
    public function setExternalPostRequestBodyClickedAtMember1(?ExternalPostRequestBody_clickedAtMember1 $value): void {
        $this->externalPostRequestBody_clickedAtMember1 = $value;
    }

}
