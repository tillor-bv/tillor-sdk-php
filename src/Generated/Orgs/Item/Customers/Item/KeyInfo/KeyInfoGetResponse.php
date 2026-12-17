<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\KeyInfo;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KeyInfoGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<KeyInfoGetResponse_alarmedMeters>|null $alarmedMeters The alarmedMeters property
    */
    private ?array $alarmedMeters = null;
    
    /**
     * @var array<KeyInfoGetResponse_upcomingReservations>|null $upcomingReservations The upcomingReservations property
    */
    private ?array $upcomingReservations = null;
    
    /**
     * Instantiates a new KeyInfoGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KeyInfoGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KeyInfoGetResponse {
        return new KeyInfoGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the alarmedMeters property value. The alarmedMeters property
     * @return array<KeyInfoGetResponse_alarmedMeters>|null
    */
    public function getAlarmedMeters(): ?array {
        return $this->alarmedMeters;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alarmedMeters' => fn(ParseNode $n) => $o->setAlarmedMeters($n->getCollectionOfObjectValues([KeyInfoGetResponse_alarmedMeters::class, 'createFromDiscriminatorValue'])),
            'upcomingReservations' => fn(ParseNode $n) => $o->setUpcomingReservations($n->getCollectionOfObjectValues([KeyInfoGetResponse_upcomingReservations::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the upcomingReservations property value. The upcomingReservations property
     * @return array<KeyInfoGetResponse_upcomingReservations>|null
    */
    public function getUpcomingReservations(): ?array {
        return $this->upcomingReservations;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('alarmedMeters', $this->getAlarmedMeters());
        $writer->writeCollectionOfObjectValues('upcomingReservations', $this->getUpcomingReservations());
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
     * Sets the alarmedMeters property value. The alarmedMeters property
     * @param array<KeyInfoGetResponse_alarmedMeters>|null $value Value to set for the alarmedMeters property.
    */
    public function setAlarmedMeters(?array $value): void {
        $this->alarmedMeters = $value;
    }

    /**
     * Sets the upcomingReservations property value. The upcomingReservations property
     * @param array<KeyInfoGetResponse_upcomingReservations>|null $value Value to set for the upcomingReservations property.
    */
    public function setUpcomingReservations(?array $value): void {
        $this->upcomingReservations = $value;
    }

}
