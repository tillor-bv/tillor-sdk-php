<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item\Navigation;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NavigationGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $currentIndex The currentIndex property
    */
    private ?float $currentIndex = null;
    
    /**
     * @var NavigationGetResponse_nextPaymentReport|null $nextPaymentReport The nextPaymentReport property
    */
    private ?NavigationGetResponse_nextPaymentReport $nextPaymentReport = null;
    
    /**
     * @var NavigationGetResponse_previousPaymentReport|null $previousPaymentReport The previousPaymentReport property
    */
    private ?NavigationGetResponse_previousPaymentReport $previousPaymentReport = null;
    
    /**
     * @var float|null $totalPaymentReports The totalPaymentReports property
    */
    private ?float $totalPaymentReports = null;
    
    /**
     * Instantiates a new NavigationGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NavigationGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NavigationGetResponse {
        return new NavigationGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currentIndex property value. The currentIndex property
     * @return float|null
    */
    public function getCurrentIndex(): ?float {
        return $this->currentIndex;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currentIndex' => fn(ParseNode $n) => $o->setCurrentIndex($n->getFloatValue()),
            'nextPaymentReport' => fn(ParseNode $n) => $o->setNextPaymentReport($n->getObjectValue([NavigationGetResponse_nextPaymentReport::class, 'createFromDiscriminatorValue'])),
            'previousPaymentReport' => fn(ParseNode $n) => $o->setPreviousPaymentReport($n->getObjectValue([NavigationGetResponse_previousPaymentReport::class, 'createFromDiscriminatorValue'])),
            'totalPaymentReports' => fn(ParseNode $n) => $o->setTotalPaymentReports($n->getFloatValue()),
        ];
    }

    /**
     * Gets the nextPaymentReport property value. The nextPaymentReport property
     * @return NavigationGetResponse_nextPaymentReport|null
    */
    public function getNextPaymentReport(): ?NavigationGetResponse_nextPaymentReport {
        return $this->nextPaymentReport;
    }

    /**
     * Gets the previousPaymentReport property value. The previousPaymentReport property
     * @return NavigationGetResponse_previousPaymentReport|null
    */
    public function getPreviousPaymentReport(): ?NavigationGetResponse_previousPaymentReport {
        return $this->previousPaymentReport;
    }

    /**
     * Gets the totalPaymentReports property value. The totalPaymentReports property
     * @return float|null
    */
    public function getTotalPaymentReports(): ?float {
        return $this->totalPaymentReports;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('currentIndex', $this->getCurrentIndex());
        $writer->writeObjectValue('nextPaymentReport', $this->getNextPaymentReport());
        $writer->writeObjectValue('previousPaymentReport', $this->getPreviousPaymentReport());
        $writer->writeFloatValue('totalPaymentReports', $this->getTotalPaymentReports());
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
     * Sets the currentIndex property value. The currentIndex property
     * @param float|null $value Value to set for the currentIndex property.
    */
    public function setCurrentIndex(?float $value): void {
        $this->currentIndex = $value;
    }

    /**
     * Sets the nextPaymentReport property value. The nextPaymentReport property
     * @param NavigationGetResponse_nextPaymentReport|null $value Value to set for the nextPaymentReport property.
    */
    public function setNextPaymentReport(?NavigationGetResponse_nextPaymentReport $value): void {
        $this->nextPaymentReport = $value;
    }

    /**
     * Sets the previousPaymentReport property value. The previousPaymentReport property
     * @param NavigationGetResponse_previousPaymentReport|null $value Value to set for the previousPaymentReport property.
    */
    public function setPreviousPaymentReport(?NavigationGetResponse_previousPaymentReport $value): void {
        $this->previousPaymentReport = $value;
    }

    /**
     * Sets the totalPaymentReports property value. The totalPaymentReports property
     * @param float|null $value Value to set for the totalPaymentReports property.
    */
    public function setTotalPaymentReports(?float $value): void {
        $this->totalPaymentReports = $value;
    }

}
