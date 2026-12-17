<?php

namespace Tillor\Generated\Orgs\Item\AccessControllers\ClearApbList;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ClearApbListPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ClearApbListPostRequestBody_accessMethodType|null $accessMethodType The accessMethodType property
    */
    private ?ClearApbListPostRequestBody_accessMethodType $accessMethodType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * Instantiates a new ClearApbListPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClearApbListPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClearApbListPostRequestBody {
        return new ClearApbListPostRequestBody();
    }

    /**
     * Gets the accessMethodType property value. The accessMethodType property
     * @return ClearApbListPostRequestBody_accessMethodType|null
    */
    public function getAccessMethodType(): ?ClearApbListPostRequestBody_accessMethodType {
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethodType' => fn(ParseNode $n) => $o->setAccessMethodType($n->getEnumValue(ClearApbListPostRequestBody_accessMethodType::class)),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('accessMethodType', $this->getAccessMethodType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodType property value. The accessMethodType property
     * @param ClearApbListPostRequestBody_accessMethodType|null $value Value to set for the accessMethodType property.
    */
    public function setAccessMethodType(?ClearApbListPostRequestBody_accessMethodType $value): void {
        $this->accessMethodType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

}
