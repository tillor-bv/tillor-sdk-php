<?php

namespace Tillor\Generated\Orgs\Item\Products\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PutRequestBody_configuredActions implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var PutRequestBody_configuredActions_actionType|null $actionType The actionType property
    */
    private ?PutRequestBody_configuredActions_actionType $actionType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PutRequestBody_configuredActions_config|null $config The config property
    */
    private ?PutRequestBody_configuredActions_config $config = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var int|null $sortOrder The sortOrder property
    */
    private ?int $sortOrder = null;
    
    /**
     * Instantiates a new PutRequestBody_configuredActions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setSortOrder(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_configuredActions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_configuredActions {
        return new PutRequestBody_configuredActions();
    }

    /**
     * Gets the actionType property value. The actionType property
     * @return PutRequestBody_configuredActions_actionType|null
    */
    public function getActionType(): ?PutRequestBody_configuredActions_actionType {
        return $this->actionType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the config property value. The config property
     * @return PutRequestBody_configuredActions_config|null
    */
    public function getConfig(): ?PutRequestBody_configuredActions_config {
        return $this->config;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actionType' => fn(ParseNode $n) => $o->setActionType($n->getEnumValue(PutRequestBody_configuredActions_actionType::class)),
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([PutRequestBody_configuredActions_config::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return int|null
    */
    public function getSortOrder(): ?int {
        return $this->sortOrder;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('actionType', $this->getActionType());
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeIntegerValue('sortOrder', $this->getSortOrder());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actionType property value. The actionType property
     * @param PutRequestBody_configuredActions_actionType|null $value Value to set for the actionType property.
    */
    public function setActionType(?PutRequestBody_configuredActions_actionType $value): void {
        $this->actionType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the config property value. The config property
     * @param PutRequestBody_configuredActions_config|null $value Value to set for the config property.
    */
    public function setConfig(?PutRequestBody_configuredActions_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param int|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?int $value): void {
        $this->sortOrder = $value;
    }

}
