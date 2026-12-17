<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GroupsPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var GroupsPatchRequestBody_target|null $target The target property
    */
    private ?GroupsPatchRequestBody_target $target = null;
    
    /**
     * Instantiates a new GroupsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GroupsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GroupsPatchRequestBody {
        return new GroupsPatchRequestBody();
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
            'target' => fn(ParseNode $n) => $o->setTarget($n->getObjectValue([GroupsPatchRequestBody_target::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the target property value. The target property
     * @return GroupsPatchRequestBody_target|null
    */
    public function getTarget(): ?GroupsPatchRequestBody_target {
        return $this->target;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('target', $this->getTarget());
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
     * Sets the target property value. The target property
     * @param GroupsPatchRequestBody_target|null $value Value to set for the target property.
    */
    public function setTarget(?GroupsPatchRequestBody_target $value): void {
        $this->target = $value;
    }

}
