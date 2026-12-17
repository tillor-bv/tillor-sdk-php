<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item\Book;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BookPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $dueDateDays The dueDateDays property
    */
    private ?int $dueDateDays = null;
    
    /**
     * @var bool|null $force The force property
    */
    private ?bool $force = null;
    
    /**
     * @var BookPostRequestBody_ledgerBalanceOverride|null $ledgerBalanceOverride The ledgerBalanceOverride property
    */
    private ?BookPostRequestBody_ledgerBalanceOverride $ledgerBalanceOverride = null;
    
    /**
     * Instantiates a new BookPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BookPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BookPostRequestBody {
        return new BookPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the dueDateDays property value. The dueDateDays property
     * @return int|null
    */
    public function getDueDateDays(): ?int {
        return $this->dueDateDays;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'dueDateDays' => fn(ParseNode $n) => $o->setDueDateDays($n->getIntegerValue()),
            'force' => fn(ParseNode $n) => $o->setForce($n->getBooleanValue()),
            'ledgerBalanceOverride' => fn(ParseNode $n) => $o->setLedgerBalanceOverride($n->getObjectValue([BookPostRequestBody_ledgerBalanceOverride::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the force property value. The force property
     * @return bool|null
    */
    public function getForce(): ?bool {
        return $this->force;
    }

    /**
     * Gets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @return BookPostRequestBody_ledgerBalanceOverride|null
    */
    public function getLedgerBalanceOverride(): ?BookPostRequestBody_ledgerBalanceOverride {
        return $this->ledgerBalanceOverride;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('dueDateDays', $this->getDueDateDays());
        $writer->writeBooleanValue('force', $this->getForce());
        $writer->writeObjectValue('ledgerBalanceOverride', $this->getLedgerBalanceOverride());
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
     * Sets the dueDateDays property value. The dueDateDays property
     * @param int|null $value Value to set for the dueDateDays property.
    */
    public function setDueDateDays(?int $value): void {
        $this->dueDateDays = $value;
    }

    /**
     * Sets the force property value. The force property
     * @param bool|null $value Value to set for the force property.
    */
    public function setForce(?bool $value): void {
        $this->force = $value;
    }

    /**
     * Sets the ledgerBalanceOverride property value. The ledgerBalanceOverride property
     * @param BookPostRequestBody_ledgerBalanceOverride|null $value Value to set for the ledgerBalanceOverride property.
    */
    public function setLedgerBalanceOverride(?BookPostRequestBody_ledgerBalanceOverride $value): void {
        $this->ledgerBalanceOverride = $value;
    }

}
