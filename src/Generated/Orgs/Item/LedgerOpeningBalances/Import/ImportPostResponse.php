<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ImportPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $created The created property
    */
    private ?float $created = null;
    
    /**
     * @var float|null $skipped The skipped property
    */
    private ?float $skipped = null;
    
    /**
     * @var float|null $unchanged The unchanged property
    */
    private ?float $unchanged = null;
    
    /**
     * @var float|null $updated The updated property
    */
    private ?float $updated = null;
    
    /**
     * Instantiates a new ImportPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImportPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImportPostResponse {
        return new ImportPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the created property value. The created property
     * @return float|null
    */
    public function getCreated(): ?float {
        return $this->created;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'created' => fn(ParseNode $n) => $o->setCreated($n->getFloatValue()),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getFloatValue()),
            'unchanged' => fn(ParseNode $n) => $o->setUnchanged($n->getFloatValue()),
            'updated' => fn(ParseNode $n) => $o->setUpdated($n->getFloatValue()),
        ];
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return float|null
    */
    public function getSkipped(): ?float {
        return $this->skipped;
    }

    /**
     * Gets the unchanged property value. The unchanged property
     * @return float|null
    */
    public function getUnchanged(): ?float {
        return $this->unchanged;
    }

    /**
     * Gets the updated property value. The updated property
     * @return float|null
    */
    public function getUpdated(): ?float {
        return $this->updated;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('created', $this->getCreated());
        $writer->writeFloatValue('skipped', $this->getSkipped());
        $writer->writeFloatValue('unchanged', $this->getUnchanged());
        $writer->writeFloatValue('updated', $this->getUpdated());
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
     * Sets the created property value. The created property
     * @param float|null $value Value to set for the created property.
    */
    public function setCreated(?float $value): void {
        $this->created = $value;
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param float|null $value Value to set for the skipped property.
    */
    public function setSkipped(?float $value): void {
        $this->skipped = $value;
    }

    /**
     * Sets the unchanged property value. The unchanged property
     * @param float|null $value Value to set for the unchanged property.
    */
    public function setUnchanged(?float $value): void {
        $this->unchanged = $value;
    }

    /**
     * Sets the updated property value. The updated property
     * @param float|null $value Value to set for the updated property.
    */
    public function setUpdated(?float $value): void {
        $this->updated = $value;
    }

}
