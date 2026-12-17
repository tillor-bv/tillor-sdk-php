<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups\Item\SyncPayments;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SyncPaymentsPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<SyncPaymentsPostResponse_failed>|null $failed The failed property
    */
    private ?array $failed = null;
    
    /**
     * @var int|null $skipped The skipped property
    */
    private ?int $skipped = null;
    
    /**
     * @var int|null $synced The synced property
    */
    private ?int $synced = null;
    
    /**
     * Instantiates a new SyncPaymentsPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SyncPaymentsPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SyncPaymentsPostResponse {
        return new SyncPaymentsPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the failed property value. The failed property
     * @return array<SyncPaymentsPostResponse_failed>|null
    */
    public function getFailed(): ?array {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getCollectionOfObjectValues([SyncPaymentsPostResponse_failed::class, 'createFromDiscriminatorValue'])),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getIntegerValue()),
            'synced' => fn(ParseNode $n) => $o->setSynced($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return int|null
    */
    public function getSkipped(): ?int {
        return $this->skipped;
    }

    /**
     * Gets the synced property value. The synced property
     * @return int|null
    */
    public function getSynced(): ?int {
        return $this->synced;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('failed', $this->getFailed());
        $writer->writeIntegerValue('skipped', $this->getSkipped());
        $writer->writeIntegerValue('synced', $this->getSynced());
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
     * Sets the failed property value. The failed property
     * @param array<SyncPaymentsPostResponse_failed>|null $value Value to set for the failed property.
    */
    public function setFailed(?array $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param int|null $value Value to set for the skipped property.
    */
    public function setSkipped(?int $value): void {
        $this->skipped = $value;
    }

    /**
     * Sets the synced property value. The synced property
     * @param int|null $value Value to set for the synced property.
    */
    public function setSynced(?int $value): void {
        $this->synced = $value;
    }

}
