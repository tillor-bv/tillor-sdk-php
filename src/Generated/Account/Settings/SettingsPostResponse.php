<?php

namespace Tillor\Generated\Account\Settings;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SettingsPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $showLedgerInProductSelect The showLedgerInProductSelect property
    */
    private ?bool $showLedgerInProductSelect = null;
    
    /**
     * @var SettingsPostResponse_taskCardDensity|null $taskCardDensity The taskCardDensity property
    */
    private ?SettingsPostResponse_taskCardDensity $taskCardDensity = null;
    
    /**
     * Instantiates a new SettingsPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SettingsPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SettingsPostResponse {
        return new SettingsPostResponse();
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
            'showLedgerInProductSelect' => fn(ParseNode $n) => $o->setShowLedgerInProductSelect($n->getBooleanValue()),
            'taskCardDensity' => fn(ParseNode $n) => $o->setTaskCardDensity($n->getEnumValue(SettingsPostResponse_taskCardDensity::class)),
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
     * @return SettingsPostResponse_taskCardDensity|null
    */
    public function getTaskCardDensity(): ?SettingsPostResponse_taskCardDensity {
        return $this->taskCardDensity;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('showLedgerInProductSelect', $this->getShowLedgerInProductSelect());
        $writer->writeEnumValue('taskCardDensity', $this->getTaskCardDensity());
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
     * Sets the showLedgerInProductSelect property value. The showLedgerInProductSelect property
     * @param bool|null $value Value to set for the showLedgerInProductSelect property.
    */
    public function setShowLedgerInProductSelect(?bool $value): void {
        $this->showLedgerInProductSelect = $value;
    }

    /**
     * Sets the taskCardDensity property value. The taskCardDensity property
     * @param SettingsPostResponse_taskCardDensity|null $value Value to set for the taskCardDensity property.
    */
    public function setTaskCardDensity(?SettingsPostResponse_taskCardDensity $value): void {
        $this->taskCardDensity = $value;
    }

}
