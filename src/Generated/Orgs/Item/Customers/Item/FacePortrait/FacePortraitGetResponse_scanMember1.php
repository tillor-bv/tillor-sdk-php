<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\FacePortrait;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FacePortraitGetResponse_scanMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FacePortraitGetResponse_scanMember1_facePictureS3Key|null $facePictureS3Key The facePictureS3Key property
    */
    private ?FacePortraitGetResponse_scanMember1_facePictureS3Key $facePictureS3Key = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * Instantiates a new FacePortraitGetResponse_scanMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FacePortraitGetResponse_scanMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FacePortraitGetResponse_scanMember1 {
        return new FacePortraitGetResponse_scanMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the facePictureS3Key property value. The facePictureS3Key property
     * @return FacePortraitGetResponse_scanMember1_facePictureS3Key|null
    */
    public function getFacePictureS3Key(): ?FacePortraitGetResponse_scanMember1_facePictureS3Key {
        return $this->facePictureS3Key;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'facePictureS3Key' => fn(ParseNode $n) => $o->setFacePictureS3Key($n->getObjectValue([FacePortraitGetResponse_scanMember1_facePictureS3Key::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('facePictureS3Key', $this->getFacePictureS3Key());
        $writer->writeStringValue('id', $this->getId());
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
     * Sets the facePictureS3Key property value. The facePictureS3Key property
     * @param FacePortraitGetResponse_scanMember1_facePictureS3Key|null $value Value to set for the facePictureS3Key property.
    */
    public function setFacePictureS3Key(?FacePortraitGetResponse_scanMember1_facePictureS3Key $value): void {
        $this->facePictureS3Key = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

}
