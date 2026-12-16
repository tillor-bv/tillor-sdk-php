<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskLabelsPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskLabelsPostRequestBody_color|null $color The color property
    */
    private ?TaskLabelsPostRequestBody_color $color = null;
    
    /**
     * @var TaskLabelsPostRequestBody_description|null $description The description property
    */
    private ?TaskLabelsPostRequestBody_description $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TaskLabelsPostRequestBody_targetDays|null $targetDays The targetDays property
    */
    private ?TaskLabelsPostRequestBody_targetDays $targetDays = null;
    
    /**
     * Instantiates a new TaskLabelsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskLabelsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskLabelsPostRequestBody {
        return new TaskLabelsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. The color property
     * @return TaskLabelsPostRequestBody_color|null
    */
    public function getColor(): ?TaskLabelsPostRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the description property value. The description property
     * @return TaskLabelsPostRequestBody_description|null
    */
    public function getDescription(): ?TaskLabelsPostRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getEnumValue(TaskLabelsPostRequestBody_color::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TaskLabelsPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'targetDays' => fn(ParseNode $n) => $o->setTargetDays($n->getObjectValue([TaskLabelsPostRequestBody_targetDays::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the targetDays property value. The targetDays property
     * @return TaskLabelsPostRequestBody_targetDays|null
    */
    public function getTargetDays(): ?TaskLabelsPostRequestBody_targetDays {
        return $this->targetDays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('color', $this->getColor());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('targetDays', $this->getTargetDays());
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
     * Sets the color property value. The color property
     * @param TaskLabelsPostRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?TaskLabelsPostRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TaskLabelsPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TaskLabelsPostRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the targetDays property value. The targetDays property
     * @param TaskLabelsPostRequestBody_targetDays|null $value Value to set for the targetDays property.
    */
    public function setTargetDays(?TaskLabelsPostRequestBody_targetDays $value): void {
        $this->targetDays = $value;
    }

}
