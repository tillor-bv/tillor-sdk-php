<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PromoCodeDeleteResponse_quoteMember1_promoMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_amount|null $amount The amount property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_amount $amount = null;
    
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
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights|null $maxNights The maxNights property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights $maxNights = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage|null $percentage The percentage property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage $percentage = null;
    
    /**
     * @var bool|null $rejected The rejected property
    */
    private ?bool $rejected = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom|null $stayFrom The stayFrom property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom $stayFrom = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo|null $stayTo The stayTo property
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo $stayTo = null;
    
    /**
     * Instantiates a new PromoCodeDeleteResponse_quoteMember1_promoMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_promoMember1 {
        return new PromoCodeDeleteResponse_quoteMember1_promoMember1();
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
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_amount|null
    */
    public function getAmount(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_amount {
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
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promoMember1_amount::class, 'createFromDiscriminatorValue'])),
            'appliesToExtras' => fn(ParseNode $n) => $o->setAppliesToExtras($n->getBooleanValue()),
            'appliesToTouristTax' => fn(ParseNode $n) => $o->setAppliesToTouristTax($n->getBooleanValue()),
            'checkInWeekdays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setCheckInWeekdays($val);
            },
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'firstBookingOnly' => fn(ParseNode $n) => $o->setFirstBookingOnly($n->getBooleanValue()),
            'firstStayOnly' => fn(ParseNode $n) => $o->setFirstStayOnly($n->getBooleanValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights::class, 'createFromDiscriminatorValue'])),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage::class, 'createFromDiscriminatorValue'])),
            'rejected' => fn(ParseNode $n) => $o->setRejected($n->getBooleanValue()),
            'stayFrom' => fn(ParseNode $n) => $o->setStayFrom($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom::class, 'createFromDiscriminatorValue'])),
            'stayTo' => fn(ParseNode $n) => $o->setStayTo($n->getObjectValue([PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo::class, 'createFromDiscriminatorValue'])),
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
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights|null
    */
    public function getMaxNights(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights {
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
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage|null
    */
    public function getPercentage(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage {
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
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom|null
    */
    public function getStayFrom(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom {
        return $this->stayFrom;
    }

    /**
     * Gets the stayTo property value. The stayTo property
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo|null
    */
    public function getStayTo(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo {
        return $this->stayTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('amount', $this->getAmount());
        $writer->writeBooleanValue('appliesToExtras', $this->getAppliesToExtras());
        $writer->writeBooleanValue('appliesToTouristTax', $this->getAppliesToTouristTax());
        $writer->writeCollectionOfPrimitiveValues('checkInWeekdays', $this->getCheckInWeekdays());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeBooleanValue('firstBookingOnly', $this->getFirstBookingOnly());
        $writer->writeBooleanValue('firstStayOnly', $this->getFirstStayOnly());
        $writer->writeObjectValue('maxNights', $this->getMaxNights());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeObjectValue('percentage', $this->getPercentage());
        $writer->writeBooleanValue('rejected', $this->getRejected());
        $writer->writeObjectValue('stayFrom', $this->getStayFrom());
        $writer->writeObjectValue('stayTo', $this->getStayTo());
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
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_amount|null $value Value to set for the amount property.
    */
    public function setAmount(?PromoCodeDeleteResponse_quoteMember1_promoMember1_amount $value): void {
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
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?PromoCodeDeleteResponse_quoteMember1_promoMember1_maxNights $value): void {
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
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage|null $value Value to set for the percentage property.
    */
    public function setPercentage(?PromoCodeDeleteResponse_quoteMember1_promoMember1_percentage $value): void {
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
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom|null $value Value to set for the stayFrom property.
    */
    public function setStayFrom(?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom $value): void {
        $this->stayFrom = $value;
    }

    /**
     * Sets the stayTo property value. The stayTo property
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo|null $value Value to set for the stayTo property.
    */
    public function setStayTo(?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayTo $value): void {
        $this->stayTo = $value;
    }

}
