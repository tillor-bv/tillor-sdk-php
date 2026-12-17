<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Tags;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TagsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $aiCanApply The aiCanApply property
    */
    private ?bool $aiCanApply = null;
    
    /**
     * @var TagsPostRequestBody_color|null $color The color property
    */
    private ?TagsPostRequestBody_color $color = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * Instantiates a new TagsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAiCanApply(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TagsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TagsPostRequestBody {
        return new TagsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiCanApply property value. The aiCanApply property
     * @return bool|null
    */
    public function getAiCanApply(): ?bool {
        return $this->aiCanApply;
    }

    /**
     * Gets the color property value. The color property
     * @return TagsPostRequestBody_color|null
    */
    public function getColor(): ?TagsPostRequestBody_color {
        return $this->color;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiCanApply' => fn(ParseNode $n) => $o->setAiCanApply($n->getBooleanValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getEnumValue(TagsPostRequestBody_color::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('aiCanApply', $this->getAiCanApply());
        $writer->writeEnumValue('color', $this->getColor());
        $writer->writeStringValue('name', $this->getName());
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
     * Sets the aiCanApply property value. The aiCanApply property
     * @param bool|null $value Value to set for the aiCanApply property.
    */
    public function setAiCanApply(?bool $value): void {
        $this->aiCanApply = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param TagsPostRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?TagsPostRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

}
