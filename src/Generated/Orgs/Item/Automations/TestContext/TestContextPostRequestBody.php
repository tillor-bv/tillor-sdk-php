<?php

namespace Tillor\Generated\Orgs\Item\Automations\TestContext;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TestContextPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $eventKey The eventKey property
    */
    private ?string $eventKey = null;
    
    /**
     * @var TestContextPostRequestBody_records|null $records The records property
    */
    private ?TestContextPostRequestBody_records $records = null;
    
    /**
     * Instantiates a new TestContextPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TestContextPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TestContextPostRequestBody {
        return new TestContextPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the eventKey property value. The eventKey property
     * @return string|null
    */
    public function getEventKey(): ?string {
        return $this->eventKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'eventKey' => fn(ParseNode $n) => $o->setEventKey($n->getStringValue()),
            'records' => fn(ParseNode $n) => $o->setRecords($n->getObjectValue([TestContextPostRequestBody_records::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the records property value. The records property
     * @return TestContextPostRequestBody_records|null
    */
    public function getRecords(): ?TestContextPostRequestBody_records {
        return $this->records;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('eventKey', $this->getEventKey());
        $writer->writeObjectValue('records', $this->getRecords());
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
     * Sets the eventKey property value. The eventKey property
     * @param string|null $value Value to set for the eventKey property.
    */
    public function setEventKey(?string $value): void {
        $this->eventKey = $value;
    }

    /**
     * Sets the records property value. The records property
     * @param TestContextPostRequestBody_records|null $value Value to set for the records property.
    */
    public function setRecords(?TestContextPostRequestBody_records $value): void {
        $this->records = $value;
    }

}
