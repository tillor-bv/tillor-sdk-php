<?php

namespace Tillor\Generated\Orgs\Item\Organization\Users;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Users implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var Users_email|null $email The email property
    */
    private ?Users_email $email = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var Users_image|null $image The image property
    */
    private ?Users_image $image = null;
    
    /**
     * @var Users_name|null $name The name property
    */
    private ?Users_name $name = null;
    
    /**
     * @var Users_phone|null $phone The phone property
    */
    private ?Users_phone $phone = null;
    
    /**
     * Instantiates a new Users and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Users
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Users {
        return new Users();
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
     * @return Users_email|null
    */
    public function getEmail(): ?Users_email {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([Users_email::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'image' => fn(ParseNode $n) => $o->setImage($n->getObjectValue([Users_image::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([Users_name::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([Users_phone::class, 'createFromDiscriminatorValue'])),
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
     * @return Users_image|null
    */
    public function getImage(): ?Users_image {
        return $this->image;
    }

    /**
     * Gets the name property value. The name property
     * @return Users_name|null
    */
    public function getName(): ?Users_name {
        return $this->name;
    }

    /**
     * Gets the phone property value. The phone property
     * @return Users_phone|null
    */
    public function getPhone(): ?Users_phone {
        return $this->phone;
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
        $writer->writeObjectValue('phone', $this->getPhone());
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
     * @param Users_email|null $value Value to set for the email property.
    */
    public function setEmail(?Users_email $value): void {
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
     * @param Users_image|null $value Value to set for the image property.
    */
    public function setImage(?Users_image $value): void {
        $this->image = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param Users_name|null $value Value to set for the name property.
    */
    public function setName(?Users_name $value): void {
        $this->name = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param Users_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?Users_phone $value): void {
        $this->phone = $value;
    }

}
