<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SuggestionsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<SuggestionsGetResponse_items>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var SuggestionsGetResponse_provider|null $provider The provider property
    */
    private ?SuggestionsGetResponse_provider $provider = null;
    
    /**
     * Instantiates a new SuggestionsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SuggestionsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SuggestionsGetResponse {
        return new SuggestionsGetResponse();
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
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([SuggestionsGetResponse_items::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(SuggestionsGetResponse_provider::class)),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<SuggestionsGetResponse_items>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the provider property value. The provider property
     * @return SuggestionsGetResponse_provider|null
    */
    public function getProvider(): ?SuggestionsGetResponse_provider {
        return $this->provider;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeEnumValue('provider', $this->getProvider());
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
     * Sets the items property value. The items property
     * @param array<SuggestionsGetResponse_items>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param SuggestionsGetResponse_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?SuggestionsGetResponse_provider $value): void {
        $this->provider = $value;
    }

}
