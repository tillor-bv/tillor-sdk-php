<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ActivityGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<ActivityGetResponse_addedFrom>|null $addedFrom The addedFrom property
    */
    private ?array $addedFrom = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ActivityGetResponse_apple|null $apple The apple property
    */
    private ?ActivityGetResponse_apple $apple = null;
    
    /**
     * @var ActivityGetResponse_google|null $google The google property
    */
    private ?ActivityGetResponse_google $google = null;
    
    /**
     * @var ActivityGetResponse_lastTap|null $lastTap The lastTap property
    */
    private ?ActivityGetResponse_lastTap $lastTap = null;
    
    /**
     * Instantiates a new ActivityGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse {
        return new ActivityGetResponse();
    }

    /**
     * Gets the addedFrom property value. The addedFrom property
     * @return array<ActivityGetResponse_addedFrom>|null
    */
    public function getAddedFrom(): ?array {
        return $this->addedFrom;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apple property value. The apple property
     * @return ActivityGetResponse_apple|null
    */
    public function getApple(): ?ActivityGetResponse_apple {
        return $this->apple;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'addedFrom' => fn(ParseNode $n) => $o->setAddedFrom($n->getCollectionOfObjectValues([ActivityGetResponse_addedFrom::class, 'createFromDiscriminatorValue'])),
            'apple' => fn(ParseNode $n) => $o->setApple($n->getObjectValue([ActivityGetResponse_apple::class, 'createFromDiscriminatorValue'])),
            'google' => fn(ParseNode $n) => $o->setGoogle($n->getObjectValue([ActivityGetResponse_google::class, 'createFromDiscriminatorValue'])),
            'lastTap' => fn(ParseNode $n) => $o->setLastTap($n->getObjectValue([ActivityGetResponse_lastTap::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the google property value. The google property
     * @return ActivityGetResponse_google|null
    */
    public function getGoogle(): ?ActivityGetResponse_google {
        return $this->google;
    }

    /**
     * Gets the lastTap property value. The lastTap property
     * @return ActivityGetResponse_lastTap|null
    */
    public function getLastTap(): ?ActivityGetResponse_lastTap {
        return $this->lastTap;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('addedFrom', $this->getAddedFrom());
        $writer->writeObjectValue('apple', $this->getApple());
        $writer->writeObjectValue('google', $this->getGoogle());
        $writer->writeObjectValue('lastTap', $this->getLastTap());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the addedFrom property value. The addedFrom property
     * @param array<ActivityGetResponse_addedFrom>|null $value Value to set for the addedFrom property.
    */
    public function setAddedFrom(?array $value): void {
        $this->addedFrom = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the apple property value. The apple property
     * @param ActivityGetResponse_apple|null $value Value to set for the apple property.
    */
    public function setApple(?ActivityGetResponse_apple $value): void {
        $this->apple = $value;
    }

    /**
     * Sets the google property value. The google property
     * @param ActivityGetResponse_google|null $value Value to set for the google property.
    */
    public function setGoogle(?ActivityGetResponse_google $value): void {
        $this->google = $value;
    }

    /**
     * Sets the lastTap property value. The lastTap property
     * @param ActivityGetResponse_lastTap|null $value Value to set for the lastTap property.
    */
    public function setLastTap(?ActivityGetResponse_lastTap $value): void {
        $this->lastTap = $value;
    }

}
