<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Card;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=parent`.
*/
class CardGetResponse_parent implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CardGetResponse_parent_viewMemberships>|null $viewMemberships The viewMemberships property
    */
    private ?array $viewMemberships = null;
    
    /**
     * Instantiates a new CardGetResponse_parent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardGetResponse_parent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardGetResponse_parent {
        return new CardGetResponse_parent();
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
            'viewMemberships' => fn(ParseNode $n) => $o->setViewMemberships($n->getCollectionOfObjectValues([CardGetResponse_parent_viewMemberships::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the viewMemberships property value. The viewMemberships property
     * @return array<CardGetResponse_parent_viewMemberships>|null
    */
    public function getViewMemberships(): ?array {
        return $this->viewMemberships;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('viewMemberships', $this->getViewMemberships());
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
     * Sets the viewMemberships property value. The viewMemberships property
     * @param array<CardGetResponse_parent_viewMemberships>|null $value Value to set for the viewMemberships property.
    */
    public function setViewMemberships(?array $value): void {
        $this->viewMemberships = $value;
    }

}
