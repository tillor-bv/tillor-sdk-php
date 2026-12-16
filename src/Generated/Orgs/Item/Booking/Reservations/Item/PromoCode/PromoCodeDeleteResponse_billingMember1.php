<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PromoCodeDeleteResponse_billingMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_billingMember1_action|null $action The action property
    */
    private ?PromoCodeDeleteResponse_billingMember1_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $canceled The canceled property
    */
    private ?bool $canceled = null;
    
    /**
     * @var float|null $currentTotal The currentTotal property
    */
    private ?float $currentTotal = null;
    
    /**
     * @var float|null $difference The difference property
    */
    private ?float $difference = null;
    
    /**
     * @var array<PromoCodeDeleteResponse_billingMember1_documents>|null $documents The documents property
    */
    private ?array $documents = null;
    
    /**
     * @var float|null $invoicedTotal The invoicedTotal property
    */
    private ?float $invoicedTotal = null;
    
    /**
     * @var array<PromoCodeDeleteResponse_billingMember1_lines>|null $lines The lines property
    */
    private ?array $lines = null;
    
    /**
     * @var PromoCodeDeleteResponse_billingMember1_mode|null $mode The mode property
    */
    private ?PromoCodeDeleteResponse_billingMember1_mode $mode = null;
    
    /**
     * @var float|null $untrackedTotal The untrackedTotal property
    */
    private ?float $untrackedTotal = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_billingMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_billingMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_billingMember1 {
        return new PromoCodeDeleteResponse_billingMember1();
    }

    /**
     * Gets the action property value. The action property
     * @return PromoCodeDeleteResponse_billingMember1_action|null
    */
    public function getAction(): ?PromoCodeDeleteResponse_billingMember1_action {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canceled property value. The canceled property
     * @return bool|null
    */
    public function getCanceled(): ?bool {
        return $this->canceled;
    }

    /**
     * Gets the currentTotal property value. The currentTotal property
     * @return float|null
    */
    public function getCurrentTotal(): ?float {
        return $this->currentTotal;
    }

    /**
     * Gets the difference property value. The difference property
     * @return float|null
    */
    public function getDifference(): ?float {
        return $this->difference;
    }

    /**
     * Gets the documents property value. The documents property
     * @return array<PromoCodeDeleteResponse_billingMember1_documents>|null
    */
    public function getDocuments(): ?array {
        return $this->documents;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(PromoCodeDeleteResponse_billingMember1_action::class)),
            'canceled' => fn(ParseNode $n) => $o->setCanceled($n->getBooleanValue()),
            'currentTotal' => fn(ParseNode $n) => $o->setCurrentTotal($n->getFloatValue()),
            'difference' => fn(ParseNode $n) => $o->setDifference($n->getFloatValue()),
            'documents' => fn(ParseNode $n) => $o->setDocuments($n->getCollectionOfObjectValues([PromoCodeDeleteResponse_billingMember1_documents::class, 'createFromDiscriminatorValue'])),
            'invoicedTotal' => fn(ParseNode $n) => $o->setInvoicedTotal($n->getFloatValue()),
            'lines' => fn(ParseNode $n) => $o->setLines($n->getCollectionOfObjectValues([PromoCodeDeleteResponse_billingMember1_lines::class, 'createFromDiscriminatorValue'])),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(PromoCodeDeleteResponse_billingMember1_mode::class)),
            'untrackedTotal' => fn(ParseNode $n) => $o->setUntrackedTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the invoicedTotal property value. The invoicedTotal property
     * @return float|null
    */
    public function getInvoicedTotal(): ?float {
        return $this->invoicedTotal;
    }

    /**
     * Gets the lines property value. The lines property
     * @return array<PromoCodeDeleteResponse_billingMember1_lines>|null
    */
    public function getLines(): ?array {
        return $this->lines;
    }

    /**
     * Gets the mode property value. The mode property
     * @return PromoCodeDeleteResponse_billingMember1_mode|null
    */
    public function getMode(): ?PromoCodeDeleteResponse_billingMember1_mode {
        return $this->mode;
    }

    /**
     * Gets the untrackedTotal property value. The untrackedTotal property
     * @return float|null
    */
    public function getUntrackedTotal(): ?float {
        return $this->untrackedTotal;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeBooleanValue('canceled', $this->getCanceled());
        $writer->writeFloatValue('currentTotal', $this->getCurrentTotal());
        $writer->writeFloatValue('difference', $this->getDifference());
        $writer->writeCollectionOfObjectValues('documents', $this->getDocuments());
        $writer->writeFloatValue('invoicedTotal', $this->getInvoicedTotal());
        $writer->writeCollectionOfObjectValues('lines', $this->getLines());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeFloatValue('untrackedTotal', $this->getUntrackedTotal());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param PromoCodeDeleteResponse_billingMember1_action|null $value Value to set for the action property.
    */
    public function setAction(?PromoCodeDeleteResponse_billingMember1_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the canceled property value. The canceled property
     * @param bool|null $value Value to set for the canceled property.
    */
    public function setCanceled(?bool $value): void {
        $this->canceled = $value;
    }

    /**
     * Sets the currentTotal property value. The currentTotal property
     * @param float|null $value Value to set for the currentTotal property.
    */
    public function setCurrentTotal(?float $value): void {
        $this->currentTotal = $value;
    }

    /**
     * Sets the difference property value. The difference property
     * @param float|null $value Value to set for the difference property.
    */
    public function setDifference(?float $value): void {
        $this->difference = $value;
    }

    /**
     * Sets the documents property value. The documents property
     * @param array<PromoCodeDeleteResponse_billingMember1_documents>|null $value Value to set for the documents property.
    */
    public function setDocuments(?array $value): void {
        $this->documents = $value;
    }

    /**
     * Sets the invoicedTotal property value. The invoicedTotal property
     * @param float|null $value Value to set for the invoicedTotal property.
    */
    public function setInvoicedTotal(?float $value): void {
        $this->invoicedTotal = $value;
    }

    /**
     * Sets the lines property value. The lines property
     * @param array<PromoCodeDeleteResponse_billingMember1_lines>|null $value Value to set for the lines property.
    */
    public function setLines(?array $value): void {
        $this->lines = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param PromoCodeDeleteResponse_billingMember1_mode|null $value Value to set for the mode property.
    */
    public function setMode(?PromoCodeDeleteResponse_billingMember1_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the untrackedTotal property value. The untrackedTotal property
     * @param float|null $value Value to set for the untrackedTotal property.
    */
    public function setUntrackedTotal(?float $value): void {
        $this->untrackedTotal = $value;
    }

}
