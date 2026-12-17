<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item\Navigation;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NavigationGetResponse_previousPaymentReport implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var float|null $paymentCount The paymentCount property
    */
    private ?float $paymentCount = null;
    
    /**
     * @var DateTime|null $reportDate The reportDate property
    */
    private ?DateTime $reportDate = null;
    
    /**
     * Instantiates a new NavigationGetResponse_previousPaymentReport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NavigationGetResponse_previousPaymentReport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NavigationGetResponse_previousPaymentReport {
        return new NavigationGetResponse_previousPaymentReport();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'paymentCount' => fn(ParseNode $n) => $o->setPaymentCount($n->getFloatValue()),
            'reportDate' => fn(ParseNode $n) => $o->setReportDate($n->getDateTimeValue()),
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
     * Gets the paymentCount property value. The paymentCount property
     * @return float|null
    */
    public function getPaymentCount(): ?float {
        return $this->paymentCount;
    }

    /**
     * Gets the reportDate property value. The reportDate property
     * @return DateTime|null
    */
    public function getReportDate(): ?DateTime {
        return $this->reportDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('paymentCount', $this->getPaymentCount());
        $writer->writeDateTimeValue('reportDate', $this->getReportDate());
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
     * Sets the paymentCount property value. The paymentCount property
     * @param float|null $value Value to set for the paymentCount property.
    */
    public function setPaymentCount(?float $value): void {
        $this->paymentCount = $value;
    }

    /**
     * Sets the reportDate property value. The reportDate property
     * @param DateTime|null $value Value to set for the reportDate property.
    */
    public function setReportDate(?DateTime $value): void {
        $this->reportDate = $value;
    }

}
