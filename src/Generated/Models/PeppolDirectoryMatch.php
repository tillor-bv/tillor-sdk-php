<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PeppolDirectoryMatch implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<PeppolDirectoryMatch_docTypes>|null $docTypes The docTypes property
    */
    private ?array $docTypes = null;
    
    /**
     * @var array<PeppolDirectoryEntity>|null $entities The entities property
    */
    private ?array $entities = null;
    
    /**
     * @var PeppolDirectoryMatch_participantID|null $participantID The participantID property
    */
    private ?PeppolDirectoryMatch_participantID $participantID = null;
    
    /**
     * Instantiates a new PeppolDirectoryMatch and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PeppolDirectoryMatch
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PeppolDirectoryMatch {
        return new PeppolDirectoryMatch();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the docTypes property value. The docTypes property
     * @return array<PeppolDirectoryMatch_docTypes>|null
    */
    public function getDocTypes(): ?array {
        return $this->docTypes;
    }

    /**
     * Gets the entities property value. The entities property
     * @return array<PeppolDirectoryEntity>|null
    */
    public function getEntities(): ?array {
        return $this->entities;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'docTypes' => fn(ParseNode $n) => $o->setDocTypes($n->getCollectionOfObjectValues([PeppolDirectoryMatch_docTypes::class, 'createFromDiscriminatorValue'])),
            'entities' => fn(ParseNode $n) => $o->setEntities($n->getCollectionOfObjectValues([PeppolDirectoryEntity::class, 'createFromDiscriminatorValue'])),
            'participantID' => fn(ParseNode $n) => $o->setParticipantID($n->getObjectValue([PeppolDirectoryMatch_participantID::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the participantID property value. The participantID property
     * @return PeppolDirectoryMatch_participantID|null
    */
    public function getParticipantID(): ?PeppolDirectoryMatch_participantID {
        return $this->participantID;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('docTypes', $this->getDocTypes());
        $writer->writeCollectionOfObjectValues('entities', $this->getEntities());
        $writer->writeObjectValue('participantID', $this->getParticipantID());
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
     * Sets the docTypes property value. The docTypes property
     * @param array<PeppolDirectoryMatch_docTypes>|null $value Value to set for the docTypes property.
    */
    public function setDocTypes(?array $value): void {
        $this->docTypes = $value;
    }

    /**
     * Sets the entities property value. The entities property
     * @param array<PeppolDirectoryEntity>|null $value Value to set for the entities property.
    */
    public function setEntities(?array $value): void {
        $this->entities = $value;
    }

    /**
     * Sets the participantID property value. The participantID property
     * @param PeppolDirectoryMatch_participantID|null $value Value to set for the participantID property.
    */
    public function setParticipantID(?PeppolDirectoryMatch_participantID $value): void {
        $this->participantID = $value;
    }

}
