<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPostRequestBody_definitionMember12_layout implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $anchor The anchor property
    */
    private ?string $anchor = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember12_layout_position|null $position The position property
    */
    private ?DefinitionsPostRequestBody_definitionMember12_layout_position $position = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember12_layout_span|null $span The span property
    */
    private ?DefinitionsPostRequestBody_definitionMember12_layout_span $span = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember12_layout_width|null $width The width property
    */
    private ?DefinitionsPostRequestBody_definitionMember12_layout_width $width = null;
    
    /**
     * Instantiates a new DefinitionsPostRequestBody_definitionMember12_layout and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember12_layout
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember12_layout {
        return new DefinitionsPostRequestBody_definitionMember12_layout();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the anchor property value. The anchor property
     * @return string|null
    */
    public function getAnchor(): ?string {
        return $this->anchor;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'anchor' => fn(ParseNode $n) => $o->setAnchor($n->getStringValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getEnumValue(DefinitionsPostRequestBody_definitionMember12_layout_position::class)),
            'span' => fn(ParseNode $n) => $o->setSpan($n->getObjectValue([DefinitionsPostRequestBody_definitionMember12_layout_span::class, 'createFromDiscriminatorValue'])),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getEnumValue(DefinitionsPostRequestBody_definitionMember12_layout_width::class)),
        ];
    }

    /**
     * Gets the position property value. The position property
     * @return DefinitionsPostRequestBody_definitionMember12_layout_position|null
    */
    public function getPosition(): ?DefinitionsPostRequestBody_definitionMember12_layout_position {
        return $this->position;
    }

    /**
     * Gets the span property value. The span property
     * @return DefinitionsPostRequestBody_definitionMember12_layout_span|null
    */
    public function getSpan(): ?DefinitionsPostRequestBody_definitionMember12_layout_span {
        return $this->span;
    }

    /**
     * Gets the width property value. The width property
     * @return DefinitionsPostRequestBody_definitionMember12_layout_width|null
    */
    public function getWidth(): ?DefinitionsPostRequestBody_definitionMember12_layout_width {
        return $this->width;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('anchor', $this->getAnchor());
        $writer->writeEnumValue('position', $this->getPosition());
        $writer->writeObjectValue('span', $this->getSpan());
        $writer->writeEnumValue('width', $this->getWidth());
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
     * Sets the anchor property value. The anchor property
     * @param string|null $value Value to set for the anchor property.
    */
    public function setAnchor(?string $value): void {
        $this->anchor = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param DefinitionsPostRequestBody_definitionMember12_layout_position|null $value Value to set for the position property.
    */
    public function setPosition(?DefinitionsPostRequestBody_definitionMember12_layout_position $value): void {
        $this->position = $value;
    }

    /**
     * Sets the span property value. The span property
     * @param DefinitionsPostRequestBody_definitionMember12_layout_span|null $value Value to set for the span property.
    */
    public function setSpan(?DefinitionsPostRequestBody_definitionMember12_layout_span $value): void {
        $this->span = $value;
    }

    /**
     * Sets the width property value. The width property
     * @param DefinitionsPostRequestBody_definitionMember12_layout_width|null $value Value to set for the width property.
    */
    public function setWidth(?DefinitionsPostRequestBody_definitionMember12_layout_width $value): void {
        $this->width = $value;
    }

}
