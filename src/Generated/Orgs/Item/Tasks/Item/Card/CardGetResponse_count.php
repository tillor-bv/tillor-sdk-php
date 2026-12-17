<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Card;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CardGetResponse_count implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $threadComments The threadComments property
    */
    private ?float $threadComments = null;
    
    /**
     * Instantiates a new CardGetResponse_count and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardGetResponse_count
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardGetResponse_count {
        return new CardGetResponse_count();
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
            'threadComments' => fn(ParseNode $n) => $o->setThreadComments($n->getFloatValue()),
        ];
    }

    /**
     * Gets the threadComments property value. The threadComments property
     * @return float|null
    */
    public function getThreadComments(): ?float {
        return $this->threadComments;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('threadComments', $this->getThreadComments());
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
     * Sets the threadComments property value. The threadComments property
     * @param float|null $value Value to set for the threadComments property.
    */
    public function setThreadComments(?float $value): void {
        $this->threadComments = $value;
    }

}
