<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WithReservationGroupPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WithReservationGroupPatchRequestBody_name|null $name The name property
    */
    private ?WithReservationGroupPatchRequestBody_name $name = null;
    
    /**
     * @var WithReservationGroupPatchRequestBody_note|null $note The note property
    */
    private ?WithReservationGroupPatchRequestBody_note $note = null;
    
    /**
     * Instantiates a new WithReservationGroupPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithReservationGroupPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithReservationGroupPatchRequestBody {
        return new WithReservationGroupPatchRequestBody();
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
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([WithReservationGroupPatchRequestBody_name::class, 'createFromDiscriminatorValue'])),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([WithReservationGroupPatchRequestBody_note::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return WithReservationGroupPatchRequestBody_name|null
    */
    public function getName(): ?WithReservationGroupPatchRequestBody_name {
        return $this->name;
    }

    /**
     * Gets the note property value. The note property
     * @return WithReservationGroupPatchRequestBody_note|null
    */
    public function getNote(): ?WithReservationGroupPatchRequestBody_note {
        return $this->note;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('name', $this->getName());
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
     * Sets the name property value. The name property
     * @param WithReservationGroupPatchRequestBody_name|null $value Value to set for the name property.
    */
    public function setName(?WithReservationGroupPatchRequestBody_name $value): void {
        $this->name = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param WithReservationGroupPatchRequestBody_note|null $value Value to set for the note property.
    */
    public function setNote(?WithReservationGroupPatchRequestBody_note $value): void {
        $this->note = $value;
    }

}
