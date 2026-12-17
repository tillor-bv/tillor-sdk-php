<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember10_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember10_config_columns|null $columns The columns property
    */
    private ?DefinitionsPatchRequestBody_definitionMember10_config_columns $columns = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember10_config_display|null $display The display property
    */
    private ?DefinitionsPatchRequestBody_definitionMember10_config_display $display = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember10_config_overflow|null $overflow The overflow property
    */
    private ?DefinitionsPatchRequestBody_definitionMember10_config_overflow $overflow = null;
    
    /**
     * @var bool|null $separator The separator property
    */
    private ?bool $separator = null;
    
    /**
     * @var bool|null $showTitle The showTitle property
    */
    private ?bool $showTitle = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember10_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember10_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember10_config {
        return new DefinitionsPatchRequestBody_definitionMember10_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the columns property value. The columns property
     * @return DefinitionsPatchRequestBody_definitionMember10_config_columns|null
    */
    public function getColumns(): ?DefinitionsPatchRequestBody_definitionMember10_config_columns {
        return $this->columns;
    }

    /**
     * Gets the display property value. The display property
     * @return DefinitionsPatchRequestBody_definitionMember10_config_display|null
    */
    public function getDisplay(): ?DefinitionsPatchRequestBody_definitionMember10_config_display {
        return $this->display;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'columns' => fn(ParseNode $n) => $o->setColumns($n->getObjectValue([DefinitionsPatchRequestBody_definitionMember10_config_columns::class, 'createFromDiscriminatorValue'])),
            'display' => fn(ParseNode $n) => $o->setDisplay($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember10_config_display::class)),
            'overflow' => fn(ParseNode $n) => $o->setOverflow($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember10_config_overflow::class)),
            'separator' => fn(ParseNode $n) => $o->setSeparator($n->getBooleanValue()),
            'showTitle' => fn(ParseNode $n) => $o->setShowTitle($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the overflow property value. The overflow property
     * @return DefinitionsPatchRequestBody_definitionMember10_config_overflow|null
    */
    public function getOverflow(): ?DefinitionsPatchRequestBody_definitionMember10_config_overflow {
        return $this->overflow;
    }

    /**
     * Gets the separator property value. The separator property
     * @return bool|null
    */
    public function getSeparator(): ?bool {
        return $this->separator;
    }

    /**
     * Gets the showTitle property value. The showTitle property
     * @return bool|null
    */
    public function getShowTitle(): ?bool {
        return $this->showTitle;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('columns', $this->getColumns());
        $writer->writeEnumValue('display', $this->getDisplay());
        $writer->writeEnumValue('overflow', $this->getOverflow());
        $writer->writeBooleanValue('separator', $this->getSeparator());
        $writer->writeBooleanValue('showTitle', $this->getShowTitle());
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
     * Sets the columns property value. The columns property
     * @param DefinitionsPatchRequestBody_definitionMember10_config_columns|null $value Value to set for the columns property.
    */
    public function setColumns(?DefinitionsPatchRequestBody_definitionMember10_config_columns $value): void {
        $this->columns = $value;
    }

    /**
     * Sets the display property value. The display property
     * @param DefinitionsPatchRequestBody_definitionMember10_config_display|null $value Value to set for the display property.
    */
    public function setDisplay(?DefinitionsPatchRequestBody_definitionMember10_config_display $value): void {
        $this->display = $value;
    }

    /**
     * Sets the overflow property value. The overflow property
     * @param DefinitionsPatchRequestBody_definitionMember10_config_overflow|null $value Value to set for the overflow property.
    */
    public function setOverflow(?DefinitionsPatchRequestBody_definitionMember10_config_overflow $value): void {
        $this->overflow = $value;
    }

    /**
     * Sets the separator property value. The separator property
     * @param bool|null $value Value to set for the separator property.
    */
    public function setSeparator(?bool $value): void {
        $this->separator = $value;
    }

    /**
     * Sets the showTitle property value. The showTitle property
     * @param bool|null $value Value to set for the showTitle property.
    */
    public function setShowTitle(?bool $value): void {
        $this->showTitle = $value;
    }

}
