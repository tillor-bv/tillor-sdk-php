<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\TimeEntries;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;

class TimeEntriesPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $minutes The minutes property
    */
    private ?int $minutes = null;
    
    /**
     * @var TimeEntriesPostRequestBody_note|null $note The note property
    */
    private ?TimeEntriesPostRequestBody_note $note = null;
    
    /**
     * @var int|null $seconds The seconds property
    */
    private ?int $seconds = null;
    
    /**
     * @var Date|null $spentOn The spentOn property
    */
    private ?Date $spentOn = null;
    
    /**
     * Instantiates a new TimeEntriesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setSeconds(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeEntriesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeEntriesPostRequestBody {
        return new TimeEntriesPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'minutes' => fn(ParseNode $n) => $o->setMinutes($n->getIntegerValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([TimeEntriesPostRequestBody_note::class, 'createFromDiscriminatorValue'])),
            'seconds' => fn(ParseNode $n) => $o->setSeconds($n->getIntegerValue()),
            'spentOn' => fn(ParseNode $n) => $o->setSpentOn($n->getDateValue()),
        ];
    }

    /**
     * Gets the minutes property value. The minutes property
     * @return int|null
    */
    public function getMinutes(): ?int {
        return $this->minutes;
    }

    /**
     * Gets the note property value. The note property
     * @return TimeEntriesPostRequestBody_note|null
    */
    public function getNote(): ?TimeEntriesPostRequestBody_note {
        return $this->note;
    }

    /**
     * Gets the seconds property value. The seconds property
     * @return int|null
    */
    public function getSeconds(): ?int {
        return $this->seconds;
    }

    /**
     * Gets the spentOn property value. The spentOn property
     * @return Date|null
    */
    public function getSpentOn(): ?Date {
        return $this->spentOn;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('minutes', $this->getMinutes());
        $writer->writeObjectValue('note', $this->getNote());
        $writer->writeIntegerValue('seconds', $this->getSeconds());
        $writer->writeDateValue('spentOn', $this->getSpentOn());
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
     * Sets the minutes property value. The minutes property
     * @param int|null $value Value to set for the minutes property.
    */
    public function setMinutes(?int $value): void {
        $this->minutes = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param TimeEntriesPostRequestBody_note|null $value Value to set for the note property.
    */
    public function setNote(?TimeEntriesPostRequestBody_note $value): void {
        $this->note = $value;
    }

    /**
     * Sets the seconds property value. The seconds property
     * @param int|null $value Value to set for the seconds property.
    */
    public function setSeconds(?int $value): void {
        $this->seconds = $value;
    }

    /**
     * Sets the spentOn property value. The spentOn property
     * @param Date|null $value Value to set for the spentOn property.
    */
    public function setSpentOn(?Date $value): void {
        $this->spentOn = $value;
    }

}
