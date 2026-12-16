<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TypingGetResponse_staffTypersMember2 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TypingGetResponse_staffTypersMember2_image|null $image The image property
    */
    private ?TypingGetResponse_staffTypersMember2_image $image = null;
    
    /**
     * @var string|null $kind The kind property
    */
    private ?string $kind = null;
    
    /**
     * @var TypingGetResponse_staffTypersMember2_name|null $name The name property
    */
    private ?TypingGetResponse_staffTypersMember2_name $name = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new TypingGetResponse_staffTypersMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TypingGetResponse_staffTypersMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TypingGetResponse_staffTypersMember2 {
        return new TypingGetResponse_staffTypersMember2();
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
            'image' => fn(ParseNode $n) => $o->setImage($n->getObjectValue([TypingGetResponse_staffTypersMember2_image::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([TypingGetResponse_staffTypersMember2_name::class, 'createFromDiscriminatorValue'])),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the image property value. The image property
     * @return TypingGetResponse_staffTypersMember2_image|null
    */
    public function getImage(): ?TypingGetResponse_staffTypersMember2_image {
        return $this->image;
    }

    /**
     * Gets the kind property value. The kind property
     * @return string|null
    */
    public function getKind(): ?string {
        return $this->kind;
    }

    /**
     * Gets the name property value. The name property
     * @return TypingGetResponse_staffTypersMember2_name|null
    */
    public function getName(): ?TypingGetResponse_staffTypersMember2_name {
        return $this->name;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('image', $this->getImage());
        $writer->writeStringValue('kind', $this->getKind());
        $writer->writeObjectValue('name', $this->getName());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the image property value. The image property
     * @param TypingGetResponse_staffTypersMember2_image|null $value Value to set for the image property.
    */
    public function setImage(?TypingGetResponse_staffTypersMember2_image $value): void {
        $this->image = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param TypingGetResponse_staffTypersMember2_name|null $value Value to set for the name property.
    */
    public function setName(?TypingGetResponse_staffTypersMember2_name $value): void {
        $this->name = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
