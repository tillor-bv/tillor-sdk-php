<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityGetResponse_googleMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $deleteCount The deleteCount property
    */
    private ?int $deleteCount = null;
    
    /**
     * @var ActivityGetResponse_googleMember1_lastDeletedAt|null $lastDeletedAt The lastDeletedAt property
    */
    private ?ActivityGetResponse_googleMember1_lastDeletedAt $lastDeletedAt = null;
    
    /**
     * @var ActivityGetResponse_googleMember1_lastSavedAt|null $lastSavedAt The lastSavedAt property
    */
    private ?ActivityGetResponse_googleMember1_lastSavedAt $lastSavedAt = null;
    
    /**
     * @var int|null $saveCount The saveCount property
    */
    private ?int $saveCount = null;
    
    /**
     * @var ActivityGetResponse_googleMember1_saved|null $saved The saved property
    */
    private ?ActivityGetResponse_googleMember1_saved $saved = null;
    
    /**
     * Instantiates a new ActivityGetResponse_googleMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_googleMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_googleMember1 {
        return new ActivityGetResponse_googleMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the deleteCount property value. The deleteCount property
     * @return int|null
    */
    public function getDeleteCount(): ?int {
        return $this->deleteCount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'deleteCount' => fn(ParseNode $n) => $o->setDeleteCount($n->getIntegerValue()),
            'lastDeletedAt' => fn(ParseNode $n) => $o->setLastDeletedAt($n->getObjectValue([ActivityGetResponse_googleMember1_lastDeletedAt::class, 'createFromDiscriminatorValue'])),
            'lastSavedAt' => fn(ParseNode $n) => $o->setLastSavedAt($n->getObjectValue([ActivityGetResponse_googleMember1_lastSavedAt::class, 'createFromDiscriminatorValue'])),
            'saveCount' => fn(ParseNode $n) => $o->setSaveCount($n->getIntegerValue()),
            'saved' => fn(ParseNode $n) => $o->setSaved($n->getObjectValue([ActivityGetResponse_googleMember1_saved::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the lastDeletedAt property value. The lastDeletedAt property
     * @return ActivityGetResponse_googleMember1_lastDeletedAt|null
    */
    public function getLastDeletedAt(): ?ActivityGetResponse_googleMember1_lastDeletedAt {
        return $this->lastDeletedAt;
    }

    /**
     * Gets the lastSavedAt property value. The lastSavedAt property
     * @return ActivityGetResponse_googleMember1_lastSavedAt|null
    */
    public function getLastSavedAt(): ?ActivityGetResponse_googleMember1_lastSavedAt {
        return $this->lastSavedAt;
    }

    /**
     * Gets the saveCount property value. The saveCount property
     * @return int|null
    */
    public function getSaveCount(): ?int {
        return $this->saveCount;
    }

    /**
     * Gets the saved property value. The saved property
     * @return ActivityGetResponse_googleMember1_saved|null
    */
    public function getSaved(): ?ActivityGetResponse_googleMember1_saved {
        return $this->saved;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('deleteCount', $this->getDeleteCount());
        $writer->writeObjectValue('lastDeletedAt', $this->getLastDeletedAt());
        $writer->writeObjectValue('lastSavedAt', $this->getLastSavedAt());
        $writer->writeIntegerValue('saveCount', $this->getSaveCount());
        $writer->writeObjectValue('saved', $this->getSaved());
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
     * Sets the deleteCount property value. The deleteCount property
     * @param int|null $value Value to set for the deleteCount property.
    */
    public function setDeleteCount(?int $value): void {
        $this->deleteCount = $value;
    }

    /**
     * Sets the lastDeletedAt property value. The lastDeletedAt property
     * @param ActivityGetResponse_googleMember1_lastDeletedAt|null $value Value to set for the lastDeletedAt property.
    */
    public function setLastDeletedAt(?ActivityGetResponse_googleMember1_lastDeletedAt $value): void {
        $this->lastDeletedAt = $value;
    }

    /**
     * Sets the lastSavedAt property value. The lastSavedAt property
     * @param ActivityGetResponse_googleMember1_lastSavedAt|null $value Value to set for the lastSavedAt property.
    */
    public function setLastSavedAt(?ActivityGetResponse_googleMember1_lastSavedAt $value): void {
        $this->lastSavedAt = $value;
    }

    /**
     * Sets the saveCount property value. The saveCount property
     * @param int|null $value Value to set for the saveCount property.
    */
    public function setSaveCount(?int $value): void {
        $this->saveCount = $value;
    }

    /**
     * Sets the saved property value. The saved property
     * @param ActivityGetResponse_googleMember1_saved|null $value Value to set for the saved property.
    */
    public function setSaved(?ActivityGetResponse_googleMember1_saved $value): void {
        $this->saved = $value;
    }

}
