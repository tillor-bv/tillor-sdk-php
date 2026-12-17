<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskViewsPostRequestBody_definition_filter implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<TaskViewsPostRequestBody_definition_filter_conditions>|null $conditions The conditions property
    */
    private ?array $conditions = null;
    
    /**
     * @var TaskViewsPostRequestBody_definition_filter_match|null $match The match property
    */
    private ?TaskViewsPostRequestBody_definition_filter_match $match = null;
    
    /**
     * Instantiates a new TaskViewsPostRequestBody_definition_filter and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMatch(new TaskViewsPostRequestBody_definition_filter_match('all'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewsPostRequestBody_definition_filter
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewsPostRequestBody_definition_filter {
        return new TaskViewsPostRequestBody_definition_filter();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the conditions property value. The conditions property
     * @return array<TaskViewsPostRequestBody_definition_filter_conditions>|null
    */
    public function getConditions(): ?array {
        return $this->conditions;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getCollectionOfObjectValues([TaskViewsPostRequestBody_definition_filter_conditions::class, 'createFromDiscriminatorValue'])),
            'match' => fn(ParseNode $n) => $o->setMatch($n->getEnumValue(TaskViewsPostRequestBody_definition_filter_match::class)),
        ];
    }

    /**
     * Gets the match property value. The match property
     * @return TaskViewsPostRequestBody_definition_filter_match|null
    */
    public function getMatch(): ?TaskViewsPostRequestBody_definition_filter_match {
        return $this->match;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('conditions', $this->getConditions());
        $writer->writeEnumValue('match', $this->getMatch());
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
     * Sets the conditions property value. The conditions property
     * @param array<TaskViewsPostRequestBody_definition_filter_conditions>|null $value Value to set for the conditions property.
    */
    public function setConditions(?array $value): void {
        $this->conditions = $value;
    }

    /**
     * Sets the match property value. The match property
     * @param TaskViewsPostRequestBody_definition_filter_match|null $value Value to set for the match property.
    */
    public function setMatch(?TaskViewsPostRequestBody_definition_filter_match $value): void {
        $this->match = $value;
    }

}
