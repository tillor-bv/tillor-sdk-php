<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\BulkUnarchive;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BulkUnarchivePostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $updatedCount The updatedCount property
    */
    private ?int $updatedCount = null;
    
    /**
     * Instantiates a new BulkUnarchivePostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BulkUnarchivePostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BulkUnarchivePostResponse {
        return new BulkUnarchivePostResponse();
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
            'updatedCount' => fn(ParseNode $n) => $o->setUpdatedCount($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the updatedCount property value. The updatedCount property
     * @return int|null
    */
    public function getUpdatedCount(): ?int {
        return $this->updatedCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('updatedCount', $this->getUpdatedCount());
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
     * Sets the updatedCount property value. The updatedCount property
     * @param int|null $value Value to set for the updatedCount property.
    */
    public function setUpdatedCount(?int $value): void {
        $this->updatedCount = $value;
    }

}
