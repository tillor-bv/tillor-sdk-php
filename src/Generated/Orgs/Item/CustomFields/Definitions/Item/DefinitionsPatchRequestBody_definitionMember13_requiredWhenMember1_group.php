<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_groups>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match|null $match The match property
    */
    private ?DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match $match = null;
    
    /**
     * @var array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_rules>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group {
        return new DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group();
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
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_groups::class, 'createFromDiscriminatorValue'])),
            'match' => fn(ParseNode $n) => $o->setMatch($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match::class)),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_rules::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_groups>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the match property value. The match property
     * @return DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match|null
    */
    public function getMatch(): ?DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match {
        return $this->match;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_rules>|null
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
     * @param array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_groups>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the match property value. The match property
     * @param DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match|null $value Value to set for the match property.
    */
    public function setMatch(?DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_match $value): void {
        $this->match = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<DefinitionsPatchRequestBody_definitionMember13_requiredWhenMember1_group_rules>|null $value Value to set for the rules property.
    */
    public function setRules(?array $value): void {
        $this->rules = $value;
    }

}
