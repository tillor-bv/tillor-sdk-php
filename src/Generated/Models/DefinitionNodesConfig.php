<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionNodesConfig implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DefinitionNodesConfigGroups>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var DefinitionNodesConfig_match|null $match The match property
    */
    private ?DefinitionNodesConfig_match $match = null;
    
    /**
     * @var array<DefinitionNodesConfig_rules>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * Instantiates a new DefinitionNodesConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionNodesConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionNodesConfig {
        return new DefinitionNodesConfig();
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
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([DefinitionNodesConfigGroups::class, 'createFromDiscriminatorValue'])),
            'match' => fn(ParseNode $n) => $o->setMatch($n->getEnumValue(DefinitionNodesConfig_match::class)),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([DefinitionNodesConfig_rules::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<DefinitionNodesConfigGroups>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the match property value. The match property
     * @return DefinitionNodesConfig_match|null
    */
    public function getMatch(): ?DefinitionNodesConfig_match {
        return $this->match;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<DefinitionNodesConfig_rules>|null
    */
    public function getRules(): ?array {
        return $this->rules;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeEnumValue('match', $this->getMatch());
        $writer->writeCollectionOfObjectValues('rules', $this->getRules());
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
     * Sets the groups property value. The groups property
     * @param array<DefinitionNodesConfigGroups>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the match property value. The match property
     * @param DefinitionNodesConfig_match|null $value Value to set for the match property.
    */
    public function setMatch(?DefinitionNodesConfig_match $value): void {
        $this->match = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<DefinitionNodesConfig_rules>|null $value Value to set for the rules property.
    */
    public function setRules(?array $value): void {
        $this->rules = $value;
    }

}
