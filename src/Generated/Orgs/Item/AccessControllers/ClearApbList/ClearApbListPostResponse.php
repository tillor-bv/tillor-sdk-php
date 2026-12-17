<?php

namespace Tillor\Generated\Orgs\Item\AccessControllers\ClearApbList;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ClearApbListPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ClearApbListPostResponse_accessMethodType|null $accessMethodType The accessMethodType property
    */
    private ?ClearApbListPostResponse_accessMethodType $accessMethodType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $controllerCount The controllerCount property
    */
    private ?float $controllerCount = null;
    
    /**
     * @var float|null $enqueuedOperationCount The enqueuedOperationCount property
    */
    private ?float $enqueuedOperationCount = null;
    
    /**
     * Instantiates a new ClearApbListPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClearApbListPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClearApbListPostResponse {
        return new ClearApbListPostResponse();
    }

    /**
     * Gets the accessMethodType property value. The accessMethodType property
     * @return ClearApbListPostResponse_accessMethodType|null
    */
    public function getAccessMethodType(): ?ClearApbListPostResponse_accessMethodType {
        return $this->accessMethodType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the controllerCount property value. The controllerCount property
     * @return float|null
    */
    public function getControllerCount(): ?float {
        return $this->controllerCount;
    }

    /**
     * Gets the enqueuedOperationCount property value. The enqueuedOperationCount property
     * @return float|null
    */
    public function getEnqueuedOperationCount(): ?float {
        return $this->enqueuedOperationCount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethodType' => fn(ParseNode $n) => $o->setAccessMethodType($n->getEnumValue(ClearApbListPostResponse_accessMethodType::class)),
            'controllerCount' => fn(ParseNode $n) => $o->setControllerCount($n->getFloatValue()),
            'enqueuedOperationCount' => fn(ParseNode $n) => $o->setEnqueuedOperationCount($n->getFloatValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('accessMethodType', $this->getAccessMethodType());
        $writer->writeFloatValue('controllerCount', $this->getControllerCount());
        $writer->writeFloatValue('enqueuedOperationCount', $this->getEnqueuedOperationCount());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodType property value. The accessMethodType property
     * @param ClearApbListPostResponse_accessMethodType|null $value Value to set for the accessMethodType property.
    */
    public function setAccessMethodType(?ClearApbListPostResponse_accessMethodType $value): void {
        $this->accessMethodType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the controllerCount property value. The controllerCount property
     * @param float|null $value Value to set for the controllerCount property.
    */
    public function setControllerCount(?float $value): void {
        $this->controllerCount = $value;
    }

    /**
     * Sets the enqueuedOperationCount property value. The enqueuedOperationCount property
     * @param float|null $value Value to set for the enqueuedOperationCount property.
    */
    public function setEnqueuedOperationCount(?float $value): void {
        $this->enqueuedOperationCount = $value;
    }

}
