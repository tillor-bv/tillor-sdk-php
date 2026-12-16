<?php

namespace Tillor\Generated\Orgs\Item\Controllers\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ControllersPutRequestBody_settings_updatePeriodFromMember1, DateTime
*/
class ControllersPutRequestBody_settings_updatePeriodFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ControllersPutRequestBody_settings_updatePeriodFromMember1|null $controllersPutRequestBody_settings_updatePeriodFromMember1 Composed type representation for type ControllersPutRequestBody_settings_updatePeriodFromMember1
    */
    private ?ControllersPutRequestBody_settings_updatePeriodFromMember1 $controllersPutRequestBody_settings_updatePeriodFromMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControllersPutRequestBody_settings_updatePeriodFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControllersPutRequestBody_settings_updatePeriodFrom {
        $result = new ControllersPutRequestBody_settings_updatePeriodFrom();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setControllersPutRequestBodySettingsUpdatePeriodFromMember1(new ControllersPutRequestBody_settings_updatePeriodFromMember1());
        }
        return $result;
    }

    /**
     * Gets the ControllersPutRequestBody_settings_updatePeriodFromMember1 property value. Composed type representation for type ControllersPutRequestBody_settings_updatePeriodFromMember1
     * @return ControllersPutRequestBody_settings_updatePeriodFromMember1|null
    */
    public function getControllersPutRequestBodySettingsUpdatePeriodFromMember1(): ?ControllersPutRequestBody_settings_updatePeriodFromMember1 {
        return $this->controllersPutRequestBody_settings_updatePeriodFromMember1;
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
        if ($this->getControllersPutRequestBodySettingsUpdatePeriodFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getControllersPutRequestBodySettingsUpdatePeriodFromMember1());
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
            $writer->writeObjectValue(null, $this->getControllersPutRequestBodySettingsUpdatePeriodFromMember1());
        }
    }

    /**
     * Sets the ControllersPutRequestBody_settings_updatePeriodFromMember1 property value. Composed type representation for type ControllersPutRequestBody_settings_updatePeriodFromMember1
     * @param ControllersPutRequestBody_settings_updatePeriodFromMember1|null $value Value to set for the ControllersPutRequestBody_settings_updatePeriodFromMember1 property.
    */
    public function setControllersPutRequestBodySettingsUpdatePeriodFromMember1(?ControllersPutRequestBody_settings_updatePeriodFromMember1 $value): void {
        $this->controllersPutRequestBody_settings_updatePeriodFromMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
