<?php

namespace Tillor\Generated\Account\User\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserGetResponseMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserGetResponseMember1_email|null $email The email property
    */
    private ?UserGetResponseMember1_email $email = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var UserGetResponseMember1_image|null $image The image property
    */
    private ?UserGetResponseMember1_image $image = null;
    
    /**
     * @var UserGetResponseMember1_name|null $name The name property
    */
    private ?UserGetResponseMember1_name $name = null;
    
    /**
     * Instantiates a new UserGetResponseMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserGetResponseMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserGetResponseMember1 {
        return new UserGetResponseMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the email property value. The email property
     * @return UserGetResponseMember1_email|null
    */
    public function getEmail(): ?UserGetResponseMember1_email {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([UserGetResponseMember1_email::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'image' => fn(ParseNode $n) => $o->setImage($n->getObjectValue([UserGetResponseMember1_image::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([UserGetResponseMember1_name::class, 'createFromDiscriminatorValue'])),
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
     * Gets the image property value. The image property
     * @return UserGetResponseMember1_image|null
    */
    public function getImage(): ?UserGetResponseMember1_image {
        return $this->image;
    }

    /**
     * Gets the name property value. The name property
     * @return UserGetResponseMember1_name|null
    */
    public function getName(): ?UserGetResponseMember1_name {
        return $this->name;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('image', $this->getImage());
        $writer->writeObjectValue('name', $this->getName());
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
     * Sets the email property value. The email property
     * @param UserGetResponseMember1_email|null $value Value to set for the email property.
    */
    public function setEmail(?UserGetResponseMember1_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the image property value. The image property
     * @param UserGetResponseMember1_image|null $value Value to set for the image property.
    */
    public function setImage(?UserGetResponseMember1_image $value): void {
        $this->image = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param UserGetResponseMember1_name|null $value Value to set for the name property.
    */
    public function setName(?UserGetResponseMember1_name $value): void {
        $this->name = $value;
    }

}
