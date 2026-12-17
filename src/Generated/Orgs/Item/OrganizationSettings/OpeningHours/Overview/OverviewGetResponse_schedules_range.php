<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Yearly recurring range of a period; null for regular.
*/
class OverviewGetResponse_schedules_range implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $fromDay The fromDay property
    */
    private ?int $fromDay = null;
    
    /**
     * @var int|null $fromMonth The fromMonth property
    */
    private ?int $fromMonth = null;
    
    /**
     * @var int|null $untilDay The untilDay property
    */
    private ?int $untilDay = null;
    
    /**
     * @var int|null $untilMonth The untilMonth property
    */
    private ?int $untilMonth = null;
    
    /**
     * Instantiates a new OverviewGetResponse_schedules_range and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OverviewGetResponse_schedules_range
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OverviewGetResponse_schedules_range {
        return new OverviewGetResponse_schedules_range();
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
            'fromDay' => fn(ParseNode $n) => $o->setFromDay($n->getIntegerValue()),
            'fromMonth' => fn(ParseNode $n) => $o->setFromMonth($n->getIntegerValue()),
            'untilDay' => fn(ParseNode $n) => $o->setUntilDay($n->getIntegerValue()),
            'untilMonth' => fn(ParseNode $n) => $o->setUntilMonth($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the fromDay property value. The fromDay property
     * @return int|null
    */
    public function getFromDay(): ?int {
        return $this->fromDay;
    }

    /**
     * Gets the fromMonth property value. The fromMonth property
     * @return int|null
    */
    public function getFromMonth(): ?int {
        return $this->fromMonth;
    }

    /**
     * Gets the untilDay property value. The untilDay property
     * @return int|null
    */
    public function getUntilDay(): ?int {
        return $this->untilDay;
    }

    /**
     * Gets the untilMonth property value. The untilMonth property
     * @return int|null
    */
    public function getUntilMonth(): ?int {
        return $this->untilMonth;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('fromDay', $this->getFromDay());
        $writer->writeIntegerValue('fromMonth', $this->getFromMonth());
        $writer->writeIntegerValue('untilDay', $this->getUntilDay());
        $writer->writeIntegerValue('untilMonth', $this->getUntilMonth());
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
     * Sets the fromDay property value. The fromDay property
     * @param int|null $value Value to set for the fromDay property.
    */
    public function setFromDay(?int $value): void {
        $this->fromDay = $value;
    }

    /**
     * Sets the fromMonth property value. The fromMonth property
     * @param int|null $value Value to set for the fromMonth property.
    */
    public function setFromMonth(?int $value): void {
        $this->fromMonth = $value;
    }

    /**
     * Sets the untilDay property value. The untilDay property
     * @param int|null $value Value to set for the untilDay property.
    */
    public function setUntilDay(?int $value): void {
        $this->untilDay = $value;
    }

    /**
     * Sets the untilMonth property value. The untilMonth property
     * @param int|null $value Value to set for the untilMonth property.
    */
    public function setUntilMonth(?int $value): void {
        $this->untilMonth = $value;
    }

}
