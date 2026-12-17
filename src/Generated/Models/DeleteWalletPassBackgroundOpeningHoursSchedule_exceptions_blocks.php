<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $endMinutes The endMinutes property
    */
    private ?float $endMinutes = null;
    
    /**
     * @var float|null $startMinutes The startMinutes property
    */
    private ?float $startMinutes = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks {
        return new DeleteWalletPassBackgroundOpeningHoursSchedule_exceptions_blocks();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endMinutes property value. The endMinutes property
     * @return float|null
    */
    public function getEndMinutes(): ?float {
        return $this->endMinutes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endMinutes' => fn(ParseNode $n) => $o->setEndMinutes($n->getFloatValue()),
            'startMinutes' => fn(ParseNode $n) => $o->setStartMinutes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the startMinutes property value. The startMinutes property
     * @return float|null
    */
    public function getStartMinutes(): ?float {
        return $this->startMinutes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('endMinutes', $this->getEndMinutes());
        $writer->writeFloatValue('startMinutes', $this->getStartMinutes());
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
     * Sets the endMinutes property value. The endMinutes property
     * @param float|null $value Value to set for the endMinutes property.
    */
    public function setEndMinutes(?float $value): void {
        $this->endMinutes = $value;
    }

    /**
     * Sets the startMinutes property value. The startMinutes property
     * @param float|null $value Value to set for the startMinutes property.
    */
    public function setStartMinutes(?float $value): void {
        $this->startMinutes = $value;
    }

}
