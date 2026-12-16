<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, ExternalPostRequestBody_readAtMember1
*/
class ExternalPostRequestBody_readAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var ExternalPostRequestBody_readAtMember1|null $externalPostRequestBody_readAtMember1 Composed type representation for type ExternalPostRequestBody_readAtMember1
    */
    private ?ExternalPostRequestBody_readAtMember1 $externalPostRequestBody_readAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPostRequestBody_readAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPostRequestBody_readAt {
        $result = new ExternalPostRequestBody_readAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setExternalPostRequestBodyReadAtMember1(new ExternalPostRequestBody_readAtMember1());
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
     * Gets the externalPostRequestBody_readAtMember1 property value. Composed type representation for type ExternalPostRequestBody_readAtMember1
     * @return ExternalPostRequestBody_readAtMember1|null
    */
    public function getExternalPostRequestBodyReadAtMember1(): ?ExternalPostRequestBody_readAtMember1 {
        return $this->externalPostRequestBody_readAtMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExternalPostRequestBodyReadAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExternalPostRequestBodyReadAtMember1());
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
            $writer->writeObjectValue(null, $this->getExternalPostRequestBodyReadAtMember1());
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
     * Sets the externalPostRequestBody_readAtMember1 property value. Composed type representation for type ExternalPostRequestBody_readAtMember1
     * @param ExternalPostRequestBody_readAtMember1|null $value Value to set for the externalPostRequestBody_readAtMember1 property.
    */
    public function setExternalPostRequestBodyReadAtMember1(?ExternalPostRequestBody_readAtMember1 $value): void {
        $this->externalPostRequestBody_readAtMember1 = $value;
    }

}
