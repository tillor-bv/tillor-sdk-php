<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Unprovision;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UnprovisionPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $alreadyUnprovisioned The alreadyUnprovisioned property
    */
    private ?bool $alreadyUnprovisioned = null;
    
    /**
     * @var UnprovisionPostResponse_tagId|null $tagId The tagId property
    */
    private ?UnprovisionPostResponse_tagId $tagId = null;
    
    /**
     * Instantiates a new UnprovisionPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UnprovisionPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UnprovisionPostResponse {
        return new UnprovisionPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the alreadyUnprovisioned property value. The alreadyUnprovisioned property
     * @return bool|null
    */
    public function getAlreadyUnprovisioned(): ?bool {
        return $this->alreadyUnprovisioned;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alreadyUnprovisioned' => fn(ParseNode $n) => $o->setAlreadyUnprovisioned($n->getBooleanValue()),
            'tagId' => fn(ParseNode $n) => $o->setTagId($n->getObjectValue([UnprovisionPostResponse_tagId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the tagId property value. The tagId property
     * @return UnprovisionPostResponse_tagId|null
    */
    public function getTagId(): ?UnprovisionPostResponse_tagId {
        return $this->tagId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('alreadyUnprovisioned', $this->getAlreadyUnprovisioned());
        $writer->writeObjectValue('tagId', $this->getTagId());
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
     * Sets the alreadyUnprovisioned property value. The alreadyUnprovisioned property
     * @param bool|null $value Value to set for the alreadyUnprovisioned property.
    */
    public function setAlreadyUnprovisioned(?bool $value): void {
        $this->alreadyUnprovisioned = $value;
    }

    /**
     * Sets the tagId property value. The tagId property
     * @param UnprovisionPostResponse_tagId|null $value Value to set for the tagId property.
    */
    public function setTagId(?UnprovisionPostResponse_tagId $value): void {
        $this->tagId = $value;
    }

}
