<?php

namespace Tillor\Generated\Orgs\Item\Invoices\DashboardStats;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DashboardStatsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $openInvoices The openInvoices property
    */
    private ?float $openInvoices = null;
    
    /**
     * @var float|null $overdueInvoices The overdueInvoices property
    */
    private ?float $overdueInvoices = null;
    
    /**
     * @var float|null $totalInvoices The totalInvoices property
    */
    private ?float $totalInvoices = null;
    
    /**
     * @var float|null $totalOutstandingAmount The totalOutstandingAmount property
    */
    private ?float $totalOutstandingAmount = null;
    
    /**
     * Instantiates a new DashboardStatsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DashboardStatsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DashboardStatsGetResponse {
        return new DashboardStatsGetResponse();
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
            'openInvoices' => fn(ParseNode $n) => $o->setOpenInvoices($n->getFloatValue()),
            'overdueInvoices' => fn(ParseNode $n) => $o->setOverdueInvoices($n->getFloatValue()),
            'totalInvoices' => fn(ParseNode $n) => $o->setTotalInvoices($n->getFloatValue()),
            'totalOutstandingAmount' => fn(ParseNode $n) => $o->setTotalOutstandingAmount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the openInvoices property value. The openInvoices property
     * @return float|null
    */
    public function getOpenInvoices(): ?float {
        return $this->openInvoices;
    }

    /**
     * Gets the overdueInvoices property value. The overdueInvoices property
     * @return float|null
    */
    public function getOverdueInvoices(): ?float {
        return $this->overdueInvoices;
    }

    /**
     * Gets the totalInvoices property value. The totalInvoices property
     * @return float|null
    */
    public function getTotalInvoices(): ?float {
        return $this->totalInvoices;
    }

    /**
     * Gets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @return float|null
    */
    public function getTotalOutstandingAmount(): ?float {
        return $this->totalOutstandingAmount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('openInvoices', $this->getOpenInvoices());
        $writer->writeFloatValue('overdueInvoices', $this->getOverdueInvoices());
        $writer->writeFloatValue('totalInvoices', $this->getTotalInvoices());
        $writer->writeFloatValue('totalOutstandingAmount', $this->getTotalOutstandingAmount());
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
     * Sets the openInvoices property value. The openInvoices property
     * @param float|null $value Value to set for the openInvoices property.
    */
    public function setOpenInvoices(?float $value): void {
        $this->openInvoices = $value;
    }

    /**
     * Sets the overdueInvoices property value. The overdueInvoices property
     * @param float|null $value Value to set for the overdueInvoices property.
    */
    public function setOverdueInvoices(?float $value): void {
        $this->overdueInvoices = $value;
    }

    /**
     * Sets the totalInvoices property value. The totalInvoices property
     * @param float|null $value Value to set for the totalInvoices property.
    */
    public function setTotalInvoices(?float $value): void {
        $this->totalInvoices = $value;
    }

    /**
     * Sets the totalOutstandingAmount property value. The totalOutstandingAmount property
     * @param float|null $value Value to set for the totalOutstandingAmount property.
    */
    public function setTotalOutstandingAmount(?float $value): void {
        $this->totalOutstandingAmount = $value;
    }

}
