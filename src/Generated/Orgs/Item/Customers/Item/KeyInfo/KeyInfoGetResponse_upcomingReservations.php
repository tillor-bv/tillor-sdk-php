<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\KeyInfo;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KeyInfoGetResponse_upcomingReservations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $checkIn The checkIn property
    */
    private ?DateTime $checkIn = null;
    
    /**
     * @var DateTime|null $checkOut The checkOut property
    */
    private ?DateTime $checkOut = null;
    
    /**
     * @var string|null $displayId The displayId property
    */
    private ?string $displayId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var float|null $numberOfAdults The numberOfAdults property
    */
    private ?float $numberOfAdults = null;
    
    /**
     * @var float|null $numberOfAnimals The numberOfAnimals property
    */
    private ?float $numberOfAnimals = null;
    
    /**
     * @var float|null $numberOfChildren The numberOfChildren property
    */
    private ?float $numberOfChildren = null;
    
    /**
     * @var float|null $numberOfToddlers The numberOfToddlers property
    */
    private ?float $numberOfToddlers = null;
    
    /**
     * @var KeyInfoGetResponse_upcomingReservations_preferredTerrain|null $preferredTerrain The preferredTerrain property
    */
    private ?KeyInfoGetResponse_upcomingReservations_preferredTerrain $preferredTerrain = null;
    
    /**
     * @var KeyInfoGetResponse_upcomingReservations_status|null $status The status property
    */
    private ?KeyInfoGetResponse_upcomingReservations_status $status = null;
    
    /**
     * Instantiates a new KeyInfoGetResponse_upcomingReservations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KeyInfoGetResponse_upcomingReservations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KeyInfoGetResponse_upcomingReservations {
        return new KeyInfoGetResponse_upcomingReservations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkIn property value. The checkIn property
     * @return DateTime|null
    */
    public function getCheckIn(): ?DateTime {
        return $this->checkIn;
    }

    /**
     * Gets the checkOut property value. The checkOut property
     * @return DateTime|null
    */
    public function getCheckOut(): ?DateTime {
        return $this->checkOut;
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
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getDateTimeValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getDateTimeValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'numberOfAdults' => fn(ParseNode $n) => $o->setNumberOfAdults($n->getFloatValue()),
            'numberOfAnimals' => fn(ParseNode $n) => $o->setNumberOfAnimals($n->getFloatValue()),
            'numberOfChildren' => fn(ParseNode $n) => $o->setNumberOfChildren($n->getFloatValue()),
            'numberOfToddlers' => fn(ParseNode $n) => $o->setNumberOfToddlers($n->getFloatValue()),
            'preferredTerrain' => fn(ParseNode $n) => $o->setPreferredTerrain($n->getObjectValue([KeyInfoGetResponse_upcomingReservations_preferredTerrain::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(KeyInfoGetResponse_upcomingReservations_status::class)),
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
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the numberOfAdults property value. The numberOfAdults property
     * @return float|null
    */
    public function getNumberOfAdults(): ?float {
        return $this->numberOfAdults;
    }

    /**
     * Gets the numberOfAnimals property value. The numberOfAnimals property
     * @return float|null
    */
    public function getNumberOfAnimals(): ?float {
        return $this->numberOfAnimals;
    }

    /**
     * Gets the numberOfChildren property value. The numberOfChildren property
     * @return float|null
    */
    public function getNumberOfChildren(): ?float {
        return $this->numberOfChildren;
    }

    /**
     * Gets the numberOfToddlers property value. The numberOfToddlers property
     * @return float|null
    */
    public function getNumberOfToddlers(): ?float {
        return $this->numberOfToddlers;
    }

    /**
     * Gets the preferredTerrain property value. The preferredTerrain property
     * @return KeyInfoGetResponse_upcomingReservations_preferredTerrain|null
    */
    public function getPreferredTerrain(): ?KeyInfoGetResponse_upcomingReservations_preferredTerrain {
        return $this->preferredTerrain;
    }

    /**
     * Gets the status property value. The status property
     * @return KeyInfoGetResponse_upcomingReservations_status|null
    */
    public function getStatus(): ?KeyInfoGetResponse_upcomingReservations_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkIn', $this->getCheckIn());
        $writer->writeDateTimeValue('checkOut', $this->getCheckOut());
        $writer->writeStringValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeFloatValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeFloatValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeFloatValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeFloatValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeObjectValue('preferredTerrain', $this->getPreferredTerrain());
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
     * Sets the checkIn property value. The checkIn property
     * @param DateTime|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?DateTime $value): void {
        $this->checkIn = $value;
    }

    /**
     * Sets the checkOut property value. The checkOut property
     * @param DateTime|null $value Value to set for the checkOut property.
    */
    public function setCheckOut(?DateTime $value): void {
        $this->checkOut = $value;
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
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the numberOfAdults property value. The numberOfAdults property
     * @param float|null $value Value to set for the numberOfAdults property.
    */
    public function setNumberOfAdults(?float $value): void {
        $this->numberOfAdults = $value;
    }

    /**
     * Sets the numberOfAnimals property value. The numberOfAnimals property
     * @param float|null $value Value to set for the numberOfAnimals property.
    */
    public function setNumberOfAnimals(?float $value): void {
        $this->numberOfAnimals = $value;
    }

    /**
     * Sets the numberOfChildren property value. The numberOfChildren property
     * @param float|null $value Value to set for the numberOfChildren property.
    */
    public function setNumberOfChildren(?float $value): void {
        $this->numberOfChildren = $value;
    }

    /**
     * Sets the numberOfToddlers property value. The numberOfToddlers property
     * @param float|null $value Value to set for the numberOfToddlers property.
    */
    public function setNumberOfToddlers(?float $value): void {
        $this->numberOfToddlers = $value;
    }

    /**
     * Sets the preferredTerrain property value. The preferredTerrain property
     * @param KeyInfoGetResponse_upcomingReservations_preferredTerrain|null $value Value to set for the preferredTerrain property.
    */
    public function setPreferredTerrain(?KeyInfoGetResponse_upcomingReservations_preferredTerrain $value): void {
        $this->preferredTerrain = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param KeyInfoGetResponse_upcomingReservations_status|null $value Value to set for the status property.
    */
    public function setStatus(?KeyInfoGetResponse_upcomingReservations_status $value): void {
        $this->status = $value;
    }

}
