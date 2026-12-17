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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('showLedgerInProductSelect', $this->getShowLedgerInProductSelect());
    }

    /**
     * Sets the showLedgerInProductSelect property value. The showLedgerInProductSelect property
     * @param bool|null $value Value to set for the showLedgerInProductSelect property.
    */
    public function setShowLedgerInProductSelect(?bool $value): void {
        $this->showLedgerInProductSelect = $value;
    }

}
