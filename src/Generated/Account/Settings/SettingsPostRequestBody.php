<?php

namespace Tillor\Generated\Account\Settings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SettingsPostRequestBody implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var bool|null $showLedgerInProductSelect The showLedgerInProductSelect property
    */
    private ?bool $showLedgerInProductSelect = null;
    
    /**
     * @var SettingsPostRequestBody_taskCardDensity|null $taskCardDensity The taskCardDensity property
    */
    private ?SettingsPostRequestBody_taskCardDensity $taskCardDensity = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SettingsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SettingsPostRequestBody {
        return new SettingsPostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'showLedgerInProductSelect' => fn(ParseNode $n) => $o->setShowLedgerInProductSelect($n->getBooleanValue()),
            'taskCardDensity' => fn(ParseNode $n) => $o->setTaskCardDensity($n->getEnumValue(SettingsPostRequestBody_taskCardDensity::class)),
        ];
    }

    /**
     * Gets the showLedgerInProductSelect property value. The showLedgerInProductSelect property
     * @return bool|null
    */
    public function getShowLedgerInProductSelect(): ?bool {
        return $this->showLedgerInProductSelect;
    }

    /**
     * Gets the taskCardDensity property value. The taskCardDensity property
     * @return SettingsPostRequestBody_taskCardDensity|null
    */
    public function getTaskCardDensity(): ?SettingsPostRequestBody_taskCardDensity {
        return $this->taskCardDensity;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('showLedgerInProductSelect', $this->getShowLedgerInProductSelect());
        $writer->writeEnumValue('taskCardDensity', $this->getTaskCardDensity());
    }

    /**
     * Sets the showLedgerInProductSelect property value. The showLedgerInProductSelect property
     * @param bool|null $value Value to set for the showLedgerInProductSelect property.
    */
    public function setShowLedgerInProductSelect(?bool $value): void {
        $this->showLedgerInProductSelect = $value;
    }

    /**
     * Sets the taskCardDensity property value. The taskCardDensity property
     * @param SettingsPostRequestBody_taskCardDensity|null $value Value to set for the taskCardDensity property.
    */
    public function setTaskCardDensity(?SettingsPostRequestBody_taskCardDensity $value): void {
        $this->taskCardDensity = $value;
    }

}
