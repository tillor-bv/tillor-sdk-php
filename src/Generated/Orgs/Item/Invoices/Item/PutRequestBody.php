<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $confirmLineRemoval The confirmLineRemoval property
    */
    private ?bool $confirmLineRemoval = null;
    
    /**
     * @var array<PutRequestBody_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var PutRequestBody_note|null $note The note property
    */
    private ?PutRequestBody_note $note = null;
    
    /**
     * Instantiates a new PutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody {
        return new PutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the confirmLineRemoval property value. The confirmLineRemoval property
     * @return bool|null
    */
    public function getConfirmLineRemoval(): ?bool {
        return $this->confirmLineRemoval;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'confirmLineRemoval' => fn(ParseNode $n) => $o->setConfirmLineRemoval($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([PutRequestBody_items::class, 'createFromDiscriminatorValue'])),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([PutRequestBody_note::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<PutRequestBody_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the note property value. The note property
     * @return PutRequestBody_note|null
    */
    public function getNote(): ?PutRequestBody_note {
        return $this->note;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('confirmLineRemoval', $this->getConfirmLineRemoval());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeObjectValue('note', $this->getNote());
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
     * Sets the confirmLineRemoval property value. The confirmLineRemoval property
     * @param bool|null $value Value to set for the confirmLineRemoval property.
    */
    public function setConfirmLineRemoval(?bool $value): void {
        $this->confirmLineRemoval = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<PutRequestBody_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param PutRequestBody_note|null $value Value to set for the note property.
    */
    public function setNote(?PutRequestBody_note $value): void {
        $this->note = $value;
    }

}
