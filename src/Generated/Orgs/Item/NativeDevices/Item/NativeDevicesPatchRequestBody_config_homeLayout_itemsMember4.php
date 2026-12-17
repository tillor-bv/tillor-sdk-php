<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string>|null $accessPointIds The accessPointIds property
    */
    private ?array $accessPointIds = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $hideAfterSeconds The hideAfterSeconds property
    */
    private ?int $hideAfterSeconds = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $size The size property
    */
    private ?string $size = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility|null $visibility The visibility property
    */
    private ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility $visibility = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4 {
        return new NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4();
    }

    /**
     * Gets the accessPointIds property value. The accessPointIds property
     * @return array<string>|null
    */
    public function getAccessPointIds(): ?array {
        return $this->accessPointIds;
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
            'accessPointIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAccessPointIds($val);
            },
            'hideAfterSeconds' => fn(ParseNode $n) => $o->setHideAfterSeconds($n->getIntegerValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'visibility' => fn(ParseNode $n) => $o->setVisibility($n->getEnumValue(NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility::class)),
        ];
    }

    /**
     * Gets the hideAfterSeconds property value. The hideAfterSeconds property
     * @return int|null
    */
    public function getHideAfterSeconds(): ?int {
        return $this->hideAfterSeconds;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the size property value. The size property
     * @return string|null
    */
    public function getSize(): ?string {
        return $this->size;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the visibility property value. The visibility property
     * @return NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility|null
    */
    public function getVisibility(): ?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility {
        return $this->visibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('accessPointIds', $this->getAccessPointIds());
        $writer->writeIntegerValue('hideAfterSeconds', $this->getHideAfterSeconds());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('size', $this->getSize());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeEnumValue('visibility', $this->getVisibility());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessPointIds property value. The accessPointIds property
     * @param array<string>|null $value Value to set for the accessPointIds property.
    */
    public function setAccessPointIds(?array $value): void {
        $this->accessPointIds = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the hideAfterSeconds property value. The hideAfterSeconds property
     * @param int|null $value Value to set for the hideAfterSeconds property.
    */
    public function setHideAfterSeconds(?int $value): void {
        $this->hideAfterSeconds = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param string|null $value Value to set for the size property.
    */
    public function setSize(?string $value): void {
        $this->size = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the visibility property value. The visibility property
     * @param NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility|null $value Value to set for the visibility property.
    */
    public function setVisibility(?NativeDevicesPatchRequestBody_config_homeLayout_itemsMember4_visibility $value): void {
        $this->visibility = $value;
    }

}
