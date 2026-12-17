<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RegisterProvisionPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $personalUrl The personalUrl property
    */
    private ?string $personalUrl = null;
    
    /**
     * @var RegisterProvisionPostResponse_tag|null $tag The tag property
    */
    private ?RegisterProvisionPostResponse_tag $tag = null;
    
    /**
     * Instantiates a new RegisterProvisionPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostResponse {
        return new RegisterProvisionPostResponse();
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
            'personalUrl' => fn(ParseNode $n) => $o->setPersonalUrl($n->getStringValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getObjectValue([RegisterProvisionPostResponse_tag::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the personalUrl property value. The personalUrl property
     * @return string|null
    */
    public function getPersonalUrl(): ?string {
        return $this->personalUrl;
    }

    /**
     * Gets the tag property value. The tag property
     * @return RegisterProvisionPostResponse_tag|null
    */
    public function getTag(): ?RegisterProvisionPostResponse_tag {
        return $this->tag;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('personalUrl', $this->getPersonalUrl());
        $writer->writeObjectValue('tag', $this->getTag());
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
     * Sets the personalUrl property value. The personalUrl property
     * @param string|null $value Value to set for the personalUrl property.
    */
    public function setPersonalUrl(?string $value): void {
        $this->personalUrl = $value;
    }

    /**
     * Sets the tag property value. The tag property
     * @param RegisterProvisionPostResponse_tag|null $value Value to set for the tag property.
    */
    public function setTag(?RegisterProvisionPostResponse_tag $value): void {
        $this->tag = $value;
    }

}
