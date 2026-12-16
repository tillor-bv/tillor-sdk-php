<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PatchRequestBody_color|null $color The color property
    */
    private ?PatchRequestBody_color $color = null;
    
    /**
     * @var PatchRequestBody_definition|null $definition The definition property
    */
    private ?PatchRequestBody_definition $definition = null;
    
    /**
     * @var PatchRequestBody_description|null $description The description property
    */
    private ?PatchRequestBody_description $description = null;
    
    /**
     * @var PatchRequestBody_icon|null $icon The icon property
    */
    private ?PatchRequestBody_icon $icon = null;
    
    /**
     * @var PatchRequestBody_kind|null $kind The kind property
    */
    private ?PatchRequestBody_kind $kind = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var PatchRequestBody_scope|null $scope The scope property
    */
    private ?PatchRequestBody_scope $scope = null;
    
    /**
     * @var array<string>|null $sharedWithGroupIds The sharedWithGroupIds property
    */
    private ?array $sharedWithGroupIds = null;
    
    /**
     * @var array<string>|null $sharedWithIds The sharedWithIds property
    */
    private ?array $sharedWithIds = null;
    
    /**
     * Instantiates a new PatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody {
        return new PatchRequestBody();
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
     * @return PatchRequestBody_color|null
    */
    public function getColor(): ?PatchRequestBody_color {
        return $this->color;
    }

    /**
     * Gets the definition property value. The definition property
     * @return PatchRequestBody_definition|null
    */
    public function getDefinition(): ?PatchRequestBody_definition {
        return $this->definition;
    }

    /**
     * Gets the description property value. The description property
     * @return PatchRequestBody_description|null
    */
    public function getDescription(): ?PatchRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getObjectValue([PatchRequestBody_color::class, 'createFromDiscriminatorValue'])),
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([PatchRequestBody_definition::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([PatchRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getObjectValue([PatchRequestBody_icon::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(PatchRequestBody_kind::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(PatchRequestBody_scope::class)),
            'sharedWithGroupIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithGroupIds($val);
            },
            'sharedWithIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithIds($val);
            },
        ];
    }

    /**
     * Gets the icon property value. The icon property
     * @return PatchRequestBody_icon|null
    */
    public function getIcon(): ?PatchRequestBody_icon {
        return $this->icon;
    }

    /**
     * Gets the kind property value. The kind property
     * @return PatchRequestBody_kind|null
    */
    public function getKind(): ?PatchRequestBody_kind {
        return $this->kind;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the scope property value. The scope property
     * @return PatchRequestBody_scope|null
    */
    public function getScope(): ?PatchRequestBody_scope {
        return $this->scope;
    }

    /**
     * Gets the sharedWithGroupIds property value. The sharedWithGroupIds property
     * @return array<string>|null
    */
    public function getSharedWithGroupIds(): ?array {
        return $this->sharedWithGroupIds;
    }

    /**
     * Gets the sharedWithIds property value. The sharedWithIds property
     * @return array<string>|null
    */
    public function getSharedWithIds(): ?array {
        return $this->sharedWithIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('color', $this->getColor());
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('icon', $this->getIcon());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('scope', $this->getScope());
        $writer->writeCollectionOfPrimitiveValues('sharedWithGroupIds', $this->getSharedWithGroupIds());
        $writer->writeCollectionOfPrimitiveValues('sharedWithIds', $this->getSharedWithIds());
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
     * @param PatchRequestBody_color|null $value Value to set for the color property.
    */
    public function setColor(?PatchRequestBody_color $value): void {
        $this->color = $value;
    }

    /**
     * Sets the definition property value. The definition property
     * @param PatchRequestBody_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?PatchRequestBody_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param PatchRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?PatchRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param PatchRequestBody_icon|null $value Value to set for the icon property.
    */
    public function setIcon(?PatchRequestBody_icon $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param PatchRequestBody_kind|null $value Value to set for the kind property.
    */
    public function setKind(?PatchRequestBody_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the scope property value. The scope property
     * @param PatchRequestBody_scope|null $value Value to set for the scope property.
    */
    public function setScope(?PatchRequestBody_scope $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the sharedWithGroupIds property value. The sharedWithGroupIds property
     * @param array<string>|null $value Value to set for the sharedWithGroupIds property.
    */
    public function setSharedWithGroupIds(?array $value): void {
        $this->sharedWithGroupIds = $value;
    }

    /**
     * Sets the sharedWithIds property value. The sharedWithIds property
     * @param array<string>|null $value Value to set for the sharedWithIds property.
    */
    public function setSharedWithIds(?array $value): void {
        $this->sharedWithIds = $value;
    }

}
