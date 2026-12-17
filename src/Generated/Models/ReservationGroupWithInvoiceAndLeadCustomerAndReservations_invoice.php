<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountOutstanding The amountOutstanding property
    */
    private ?float $amountOutstanding = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus|null $paymentStatus The paymentStatus property
    */
    private ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus $paymentStatus = null;
    
    /**
     * @var ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status|null $status The status property
    */
    private ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status $status = null;
    
    /**
     * Instantiates a new ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice {
        return new ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountOutstanding property value. The amountOutstanding property
     * @return float|null
    */
    public function getAmountOutstanding(): ?float {
        return $this->amountOutstanding;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return string|null
    */
    public function getDisplayId(): ?string {
        return $this->displayId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountOutstanding' => fn(ParseNode $n) => $o->setAmountOutstanding($n->getFloatValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'paymentStatus' => fn(ParseNode $n) => $o->setPaymentStatus($n->getEnumValue(ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the paymentStatus property value. The paymentStatus property
     * @return ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus|null
    */
    public function getPaymentStatus(): ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus {
        return $this->paymentStatus;
    }

    /**
     * Gets the status property value. The status property
     * @return ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status|null
    */
    public function getStatus(): ?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountOutstanding', $this->getAmountOutstanding());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('paymentStatus', $this->getPaymentStatus());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the amountOutstanding property value. The amountOutstanding property
     * @param float|null $value Value to set for the amountOutstanding property.
    */
    public function setAmountOutstanding(?float $value): void {
        $this->amountOutstanding = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param string|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?string $value): void {
        $this->displayId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the paymentStatus property value. The paymentStatus property
     * @param ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus|null $value Value to set for the paymentStatus property.
    */
    public function setPaymentStatus(?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_paymentStatus $value): void {
        $this->paymentStatus = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status|null $value Value to set for the status property.
    */
    public function setStatus(?ReservationGroupWithInvoiceAndLeadCustomerAndReservations_invoice_status $value): void {
        $this->status = $value;
    }

}
