<?php

namespace Tillor\Generated\Orgs\Item\Documents\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DocumentPutRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var DocumentPutRequestBody_customFields|null $customFields The customFields property
    */
    private ?DocumentPutRequestBody_customFields $customFields = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var DocumentPutRequestBody_userMetadata|null $userMetadata The userMetadata property
    */
    private ?DocumentPutRequestBody_userMetadata $userMetadata = null;
    
    /**
     * Instantiates a new DocumentPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentPutRequestBody {
        return new DocumentPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return DocumentPutRequestBody_customFields|null
    */
    public function getCustomFields(): ?DocumentPutRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([DocumentPutRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'userMetadata' => fn(ParseNode $n) => $o->setUserMetadata($n->getObjectValue([DocumentPutRequestBody_userMetadata::class, 'createFromDiscriminatorValue'])),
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
     * Gets the userMetadata property value. The userMetadata property
     * @return DocumentPutRequestBody_userMetadata|null
    */
    public function getUserMetadata(): ?DocumentPutRequestBody_userMetadata {
        return $this->userMetadata;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('userMetadata', $this->getUserMetadata());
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param DocumentPutRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?DocumentPutRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the userMetadata property value. The userMetadata property
     * @param DocumentPutRequestBody_userMetadata|null $value Value to set for the userMetadata property.
    */
    public function setUserMetadata(?DocumentPutRequestBody_userMetadata $value): void {
        $this->userMetadata = $value;
    }

}
