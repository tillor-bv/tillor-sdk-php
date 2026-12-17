<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicesGetResponse_items_paymentInfo_acceptsPayments implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $mandate The mandate property
    */
    private ?bool $mandate = null;
    
    /**
     * @var bool|null $manual The manual property
    */
    private ?bool $manual = null;
    
    /**
     * @var bool|null $online The online property
    */
    private ?bool $online = null;
    
    /**
     * @var bool|null $terminal The terminal property
    */
    private ?bool $terminal = null;
    
    /**
     * Instantiates a new InvoicesGetResponse_items_paymentInfo_acceptsPayments and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesGetResponse_items_paymentInfo_acceptsPayments
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesGetResponse_items_paymentInfo_acceptsPayments {
        return new InvoicesGetResponse_items_paymentInfo_acceptsPayments();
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
            'mandate' => fn(ParseNode $n) => $o->setMandate($n->getBooleanValue()),
            'manual' => fn(ParseNode $n) => $o->setManual($n->getBooleanValue()),
            'online' => fn(ParseNode $n) => $o->setOnline($n->getBooleanValue()),
            'terminal' => fn(ParseNode $n) => $o->setTerminal($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the mandate property value. The mandate property
     * @return bool|null
    */
    public function getMandate(): ?bool {
        return $this->mandate;
    }

    /**
     * Gets the manual property value. The manual property
     * @return bool|null
    */
    public function getManual(): ?bool {
        return $this->manual;
    }

    /**
     * Gets the online property value. The online property
     * @return bool|null
    */
    public function getOnline(): ?bool {
        return $this->online;
    }

    /**
     * Gets the terminal property value. The terminal property
     * @return bool|null
    */
    public function getTerminal(): ?bool {
        return $this->terminal;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('mandate', $this->getMandate());
        $writer->writeBooleanValue('manual', $this->getManual());
        $writer->writeBooleanValue('online', $this->getOnline());
        $writer->writeBooleanValue('terminal', $this->getTerminal());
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
     * Sets the mandate property value. The mandate property
     * @param bool|null $value Value to set for the mandate property.
    */
    public function setMandate(?bool $value): void {
        $this->mandate = $value;
    }

    /**
     * Sets the manual property value. The manual property
     * @param bool|null $value Value to set for the manual property.
    */
    public function setManual(?bool $value): void {
        $this->manual = $value;
    }

    /**
     * Sets the online property value. The online property
     * @param bool|null $value Value to set for the online property.
    */
    public function setOnline(?bool $value): void {
        $this->online = $value;
    }

    /**
     * Sets the terminal property value. The terminal property
     * @param bool|null $value Value to set for the terminal property.
    */
    public function setTerminal(?bool $value): void {
        $this->terminal = $value;
    }

}
