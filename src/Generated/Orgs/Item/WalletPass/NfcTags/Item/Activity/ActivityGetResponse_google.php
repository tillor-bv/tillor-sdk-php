<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityGetResponse_google implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $deleteCount The deleteCount property
    */
    private ?int $deleteCount = null;
    
    /**
     * @var DateTime|null $lastDeletedAt The lastDeletedAt property
    */
    private ?DateTime $lastDeletedAt = null;
    
    /**
     * @var DateTime|null $lastSavedAt The lastSavedAt property
    */
    private ?DateTime $lastSavedAt = null;
    
    /**
     * @var int|null $saveCount The saveCount property
    */
    private ?int $saveCount = null;
    
    /**
     * @var bool|null $saved The saved property
    */
    private ?bool $saved = null;
    
    /**
     * Instantiates a new ActivityGetResponse_google and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_google
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_google {
        return new ActivityGetResponse_google();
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
            'lastDeletedAt' => fn(ParseNode $n) => $o->setLastDeletedAt($n->getDateTimeValue()),
            'lastSavedAt' => fn(ParseNode $n) => $o->setLastSavedAt($n->getDateTimeValue()),
            'saveCount' => fn(ParseNode $n) => $o->setSaveCount($n->getIntegerValue()),
            'saved' => fn(ParseNode $n) => $o->setSaved($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the lastDeletedAt property value. The lastDeletedAt property
     * @return DateTime|null
    */
    public function getLastDeletedAt(): ?DateTime {
        return $this->lastDeletedAt;
    }

    /**
     * Gets the lastSavedAt property value. The lastSavedAt property
     * @return DateTime|null
    */
    public function getLastSavedAt(): ?DateTime {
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
     * @return bool|null
    */
    public function getSaved(): ?bool {
        return $this->saved;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('deleteCount', $this->getDeleteCount());
        $writer->writeDateTimeValue('lastDeletedAt', $this->getLastDeletedAt());
        $writer->writeDateTimeValue('lastSavedAt', $this->getLastSavedAt());
        $writer->writeIntegerValue('saveCount', $this->getSaveCount());
        $writer->writeBooleanValue('saved', $this->getSaved());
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
     * @param DateTime|null $value Value to set for the lastDeletedAt property.
    */
    public function setLastDeletedAt(?DateTime $value): void {
        $this->lastDeletedAt = $value;
    }

    /**
     * Sets the lastSavedAt property value. The lastSavedAt property
     * @param DateTime|null $value Value to set for the lastSavedAt property.
    */
    public function setLastSavedAt(?DateTime $value): void {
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
     * @param bool|null $value Value to set for the saved property.
    */
    public function setSaved(?bool $value): void {
        $this->saved = $value;
    }

}
