<?php

namespace Tillor\Generated\Orgs\Item\Search;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SearchGetResponse_customer|null $customer The customer property
    */
    private ?SearchGetResponse_customer $customer = null;
    
    /**
     * @var SearchGetResponse_invoice|null $invoice The invoice property
    */
    private ?SearchGetResponse_invoice $invoice = null;
    
    /**
     * @var SearchGetResponse_meter|null $meter The meter property
    */
    private ?SearchGetResponse_meter $meter = null;
    
    /**
     * @var SearchGetResponse_nfcTag|null $nfcTag The nfcTag property
    */
    private ?SearchGetResponse_nfcTag $nfcTag = null;
    
    /**
     * @var SearchGetResponse_occupation|null $occupation The occupation property
    */
    private ?SearchGetResponse_occupation $occupation = null;
    
    /**
     * @var SearchGetResponse_paymentReport|null $paymentReport The paymentReport property
    */
    private ?SearchGetResponse_paymentReport $paymentReport = null;
    
    /**
     * @var SearchGetResponse_reservation|null $reservation The reservation property
    */
    private ?SearchGetResponse_reservation $reservation = null;
    
    /**
     * @var SearchGetResponse_task|null $task The task property
    */
    private ?SearchGetResponse_task $task = null;
    
    /**
     * @var SearchGetResponse_terrain|null $terrain The terrain property
    */
    private ?SearchGetResponse_terrain $terrain = null;
    
    /**
     * @var SearchGetResponse_voipcall|null $voipcall The voipcall property
    */
    private ?SearchGetResponse_voipcall $voipcall = null;
    
    /**
     * Instantiates a new SearchGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse {
        return new SearchGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customer property value. The customer property
     * @return SearchGetResponse_customer|null
    */
    public function getCustomer(): ?SearchGetResponse_customer {
        return $this->customer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([SearchGetResponse_customer::class, 'createFromDiscriminatorValue'])),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([SearchGetResponse_invoice::class, 'createFromDiscriminatorValue'])),
            'meter' => fn(ParseNode $n) => $o->setMeter($n->getObjectValue([SearchGetResponse_meter::class, 'createFromDiscriminatorValue'])),
            'nfcTag' => fn(ParseNode $n) => $o->setNfcTag($n->getObjectValue([SearchGetResponse_nfcTag::class, 'createFromDiscriminatorValue'])),
            'occupation' => fn(ParseNode $n) => $o->setOccupation($n->getObjectValue([SearchGetResponse_occupation::class, 'createFromDiscriminatorValue'])),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([SearchGetResponse_paymentReport::class, 'createFromDiscriminatorValue'])),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([SearchGetResponse_reservation::class, 'createFromDiscriminatorValue'])),
            'task' => fn(ParseNode $n) => $o->setTask($n->getObjectValue([SearchGetResponse_task::class, 'createFromDiscriminatorValue'])),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([SearchGetResponse_terrain::class, 'createFromDiscriminatorValue'])),
            'voipcall' => fn(ParseNode $n) => $o->setVoipcall($n->getObjectValue([SearchGetResponse_voipcall::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoice property value. The invoice property
     * @return SearchGetResponse_invoice|null
    */
    public function getInvoice(): ?SearchGetResponse_invoice {
        return $this->invoice;
    }

    /**
     * Gets the meter property value. The meter property
     * @return SearchGetResponse_meter|null
    */
    public function getMeter(): ?SearchGetResponse_meter {
        return $this->meter;
    }

    /**
     * Gets the nfcTag property value. The nfcTag property
     * @return SearchGetResponse_nfcTag|null
    */
    public function getNfcTag(): ?SearchGetResponse_nfcTag {
        return $this->nfcTag;
    }

    /**
     * Gets the occupation property value. The occupation property
     * @return SearchGetResponse_occupation|null
    */
    public function getOccupation(): ?SearchGetResponse_occupation {
        return $this->occupation;
    }

    /**
     * Gets the paymentReport property value. The paymentReport property
     * @return SearchGetResponse_paymentReport|null
    */
    public function getPaymentReport(): ?SearchGetResponse_paymentReport {
        return $this->paymentReport;
    }

    /**
     * Gets the reservation property value. The reservation property
     * @return SearchGetResponse_reservation|null
    */
    public function getReservation(): ?SearchGetResponse_reservation {
        return $this->reservation;
    }

    /**
     * Gets the task property value. The task property
     * @return SearchGetResponse_task|null
    */
    public function getTask(): ?SearchGetResponse_task {
        return $this->task;
    }

    /**
     * Gets the terrain property value. The terrain property
     * @return SearchGetResponse_terrain|null
    */
    public function getTerrain(): ?SearchGetResponse_terrain {
        return $this->terrain;
    }

    /**
     * Gets the voipcall property value. The voipcall property
     * @return SearchGetResponse_voipcall|null
    */
    public function getVoipcall(): ?SearchGetResponse_voipcall {
        return $this->voipcall;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeObjectValue('meter', $this->getMeter());
        $writer->writeObjectValue('nfcTag', $this->getNfcTag());
        $writer->writeObjectValue('occupation', $this->getOccupation());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeObjectValue('task', $this->getTask());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeObjectValue('voipcall', $this->getVoipcall());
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
     * Sets the customer property value. The customer property
     * @param SearchGetResponse_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?SearchGetResponse_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the invoice property value. The invoice property
     * @param SearchGetResponse_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?SearchGetResponse_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the meter property value. The meter property
     * @param SearchGetResponse_meter|null $value Value to set for the meter property.
    */
    public function setMeter(?SearchGetResponse_meter $value): void {
        $this->meter = $value;
    }

    /**
     * Sets the nfcTag property value. The nfcTag property
     * @param SearchGetResponse_nfcTag|null $value Value to set for the nfcTag property.
    */
    public function setNfcTag(?SearchGetResponse_nfcTag $value): void {
        $this->nfcTag = $value;
    }

    /**
     * Sets the occupation property value. The occupation property
     * @param SearchGetResponse_occupation|null $value Value to set for the occupation property.
    */
    public function setOccupation(?SearchGetResponse_occupation $value): void {
        $this->occupation = $value;
    }

    /**
     * Sets the paymentReport property value. The paymentReport property
     * @param SearchGetResponse_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?SearchGetResponse_paymentReport $value): void {
        $this->paymentReport = $value;
    }

    /**
     * Sets the reservation property value. The reservation property
     * @param SearchGetResponse_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?SearchGetResponse_reservation $value): void {
        $this->reservation = $value;
    }

    /**
     * Sets the task property value. The task property
     * @param SearchGetResponse_task|null $value Value to set for the task property.
    */
    public function setTask(?SearchGetResponse_task $value): void {
        $this->task = $value;
    }

    /**
     * Sets the terrain property value. The terrain property
     * @param SearchGetResponse_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?SearchGetResponse_terrain $value): void {
        $this->terrain = $value;
    }

    /**
     * Sets the voipcall property value. The voipcall property
     * @param SearchGetResponse_voipcall|null $value Value to set for the voipcall property.
    */
    public function setVoipcall(?SearchGetResponse_voipcall $value): void {
        $this->voipcall = $value;
    }

}
