<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PromoCodeDeleteResponse_quote_promo implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var bool|null $appliesToExtras The appliesToExtras property
    */
    private ?bool $appliesToExtras = null;
    
    /**
     * @var bool|null $appliesToTouristTax The appliesToTouristTax property
    */
    private ?bool $appliesToTouristTax = null;
    
    /**
     * @var array<int>|null $checkInWeekdays The checkInWeekdays property
    */
    private ?array $checkInWeekdays = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var bool|null $firstBookingOnly The firstBookingOnly property
    */
    private ?bool $firstBookingOnly = null;
    
    /**
     * @var bool|null $firstStayOnly The firstStayOnly property
    */
    private ?bool $firstStayOnly = null;
    
    /**
     * @var int|null $maxNights The maxNights property
    */
    private ?int $maxNights = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var float|null $percentage The percentage property
    */
    private ?float $percentage = null;
    
    /**
     * @var bool|null $rejected The rejected property
    */
    private ?bool $rejected = null;
    
    /**
     * @var string|null $stayFrom The stayFrom property
    */
    private ?string $stayFrom = null;
    
    /**
     * @var string|null $stayTo The stayTo property
    */
    private ?string $stayTo = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_quote_promo and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quote_promo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quote_promo {
        return new PromoCodeDeleteResponse_quote_promo();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the appliesToExtras property value. The appliesToExtras property
     * @return bool|null
    */
    public function getAppliesToExtras(): ?bool {
        return $this->appliesToExtras;
    }

    /**
     * Gets the appliesToTouristTax property value. The appliesToTouristTax property
     * @return bool|null
    */
    public function getAppliesToTouristTax(): ?bool {
        return $this->appliesToTouristTax;
    }

    /**
     * Gets the checkInWeekdays property value. The checkInWeekdays property
     * @return array<int>|null
    */
    public function getCheckInWeekdays(): ?array {
        return $this->checkInWeekdays;
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'appliesToExtras' => fn(ParseNode $n) => $o->setAppliesToExtras($n->getBooleanValue()),
            'appliesToTouristTax' => fn(ParseNode $n) => $o->setAppliesToTouristTax($n->getBooleanValue()),
            'checkInWeekdays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('int');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setCheckInWeekdays($val);
            },
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'firstBookingOnly' => fn(ParseNode $n) => $o->setFirstBookingOnly($n->getBooleanValue()),
            'firstStayOnly' => fn(ParseNode $n) => $o->setFirstStayOnly($n->getBooleanValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getIntegerValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getFloatValue()),
            'rejected' => fn(ParseNode $n) => $o->setRejected($n->getBooleanValue()),
            'stayFrom' => fn(ParseNode $n) => $o->setStayFrom($n->getStringValue()),
            'stayTo' => fn(ParseNode $n) => $o->setStayTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the firstBookingOnly property value. The firstBookingOnly property
     * @return bool|null
    */
    public function getFirstBookingOnly(): ?bool {
        return $this->firstBookingOnly;
    }

    /**
     * Gets the firstStayOnly property value. The firstStayOnly property
     * @return bool|null
    */
    public function getFirstStayOnly(): ?bool {
        return $this->firstStayOnly;
    }

    /**
     * Gets the maxNights property value. The maxNights property
     * @return int|null
    */
    public function getMaxNights(): ?int {
        return $this->maxNights;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return int|null
    */
    public function getMinNights(): ?int {
        return $this->minNights;
    }

    /**
     * Gets the percentage property value. The percentage property
     * @return float|null
    */
    public function getPercentage(): ?float {
        return $this->percentage;
    }

    /**
     * Gets the rejected property value. The rejected property
     * @return bool|null
    */
    public function getRejected(): ?bool {
        return $this->rejected;
    }

    /**
     * Gets the stayFrom property value. The stayFrom property
     * @return string|null
    */
    public function getStayFrom(): ?string {
        return $this->stayFrom;
    }

    /**
     * Gets the stayTo property value. The stayTo property
     * @return string|null
    */
    public function getStayTo(): ?string {
        return $this->stayTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeBooleanValue('appliesToExtras', $this->getAppliesToExtras());
        $writer->writeBooleanValue('appliesToTouristTax', $this->getAppliesToTouristTax());
        $writer->writeCollectionOfPrimitiveValues('checkInWeekdays', $this->getCheckInWeekdays());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeBooleanValue('firstBookingOnly', $this->getFirstBookingOnly());
        $writer->writeBooleanValue('firstStayOnly', $this->getFirstStayOnly());
        $writer->writeIntegerValue('maxNights', $this->getMaxNights());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeFloatValue('percentage', $this->getPercentage());
        $writer->writeBooleanValue('rejected', $this->getRejected());
        $writer->writeStringValue('stayFrom', $this->getStayFrom());
        $writer->writeStringValue('stayTo', $this->getStayTo());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the appliesToExtras property value. The appliesToExtras property
     * @param bool|null $value Value to set for the appliesToExtras property.
    */
    public function setAppliesToExtras(?bool $value): void {
        $this->appliesToExtras = $value;
    }

    /**
     * Sets the appliesToTouristTax property value. The appliesToTouristTax property
     * @param bool|null $value Value to set for the appliesToTouristTax property.
    */
    public function setAppliesToTouristTax(?bool $value): void {
        $this->appliesToTouristTax = $value;
    }

    /**
     * Sets the checkInWeekdays property value. The checkInWeekdays property
     * @param array<int>|null $value Value to set for the checkInWeekdays property.
    */
    public function setCheckInWeekdays(?array $value): void {
        $this->checkInWeekdays = $value;
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the firstBookingOnly property value. The firstBookingOnly property
     * @param bool|null $value Value to set for the firstBookingOnly property.
    */
    public function setFirstBookingOnly(?bool $value): void {
        $this->firstBookingOnly = $value;
    }

    /**
     * Sets the firstStayOnly property value. The firstStayOnly property
     * @param bool|null $value Value to set for the firstStayOnly property.
    */
    public function setFirstStayOnly(?bool $value): void {
        $this->firstStayOnly = $value;
    }

    /**
     * Sets the maxNights property value. The maxNights property
     * @param int|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?int $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param int|null $value Value to set for the minNights property.
    */
    public function setMinNights(?int $value): void {
        $this->minNights = $value;
    }

    /**
     * Sets the percentage property value. The percentage property
     * @param float|null $value Value to set for the percentage property.
    */
    public function setPercentage(?float $value): void {
        $this->percentage = $value;
    }

    /**
     * Sets the rejected property value. The rejected property
     * @param bool|null $value Value to set for the rejected property.
    */
    public function setRejected(?bool $value): void {
        $this->rejected = $value;
    }

    /**
     * Sets the stayFrom property value. The stayFrom property
     * @param string|null $value Value to set for the stayFrom property.
    */
    public function setStayFrom(?string $value): void {
        $this->stayFrom = $value;
    }

    /**
     * Sets the stayTo property value. The stayTo property
     * @param string|null $value Value to set for the stayTo property.
    */
    public function setStayTo(?string $value): void {
        $this->stayTo = $value;
    }

}
