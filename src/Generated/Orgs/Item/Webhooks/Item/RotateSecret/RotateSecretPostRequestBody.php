<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\Item\RotateSecret;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RotateSecretPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<RotateSecretPostRequestBody_include>|null $escapedInclude Relations to add to the response, as repeated keys (`include=a&include=b`); one value or a comma-separated list works too.
    */
    private ?array $escapedInclude = null;
    
    /**
     * Instantiates a new RotateSecretPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RotateSecretPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RotateSecretPostRequestBody {
        return new RotateSecretPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the include property value. Relations to add to the response, as repeated keys (`include=a&include=b`); one value or a comma-separated list works too.
     * @return array<RotateSecretPostRequestBody_include>|null
    */
    public function getEscapedInclude(): ?array {
        return $this->escapedInclude;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'include' => fn(ParseNode $n) => $o->setEscapedInclude($n->getCollectionOfEnumValues(RotateSecretPostRequestBody_include::class)),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('include', $this->getEscapedInclude());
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
     * Sets the include property value. Relations to add to the response, as repeated keys (`include=a&include=b`); one value or a comma-separated list works too.
     * @param array<RotateSecretPostRequestBody_include>|null $value Value to set for the include property.
    */
    public function setEscapedInclude(?array $value): void {
        $this->escapedInclude = $value;
    }

}
