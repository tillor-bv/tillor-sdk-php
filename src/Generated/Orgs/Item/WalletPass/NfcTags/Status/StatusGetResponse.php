<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Status;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class StatusGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var StatusGetResponse_apple|null $apple The apple property
    */
    private ?StatusGetResponse_apple $apple = null;
    
    /**
     * @var StatusGetResponse_google|null $google The google property
    */
    private ?StatusGetResponse_google $google = null;
    
    /**
     * Instantiates a new StatusGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StatusGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StatusGetResponse {
        return new StatusGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apple property value. The apple property
     * @return StatusGetResponse_apple|null
    */
    public function getApple(): ?StatusGetResponse_apple {
        return $this->apple;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apple' => fn(ParseNode $n) => $o->setApple($n->getObjectValue([StatusGetResponse_apple::class, 'createFromDiscriminatorValue'])),
            'google' => fn(ParseNode $n) => $o->setGoogle($n->getObjectValue([StatusGetResponse_google::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the google property value. The google property
     * @return StatusGetResponse_google|null
    */
    public function getGoogle(): ?StatusGetResponse_google {
        return $this->google;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('apple', $this->getApple());
        $writer->writeObjectValue('google', $this->getGoogle());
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
     * Sets the apple property value. The apple property
     * @param StatusGetResponse_apple|null $value Value to set for the apple property.
    */
    public function setApple(?StatusGetResponse_apple $value): void {
        $this->apple = $value;
    }

    /**
     * Sets the google property value. The google property
     * @param StatusGetResponse_google|null $value Value to set for the google property.
    */
    public function setGoogle(?StatusGetResponse_google $value): void {
        $this->google = $value;
    }

}
