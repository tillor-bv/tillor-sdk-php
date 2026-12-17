<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\SendToTablet;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendToTabletPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $skipVerification The skipVerification property
    */
    private ?bool $skipVerification = null;
    
    /**
     * Instantiates a new SendToTabletPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setSkipVerification(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendToTabletPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendToTabletPostRequestBody {
        return new SendToTabletPostRequestBody();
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
            'skipVerification' => fn(ParseNode $n) => $o->setSkipVerification($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the skipVerification property value. The skipVerification property
     * @return bool|null
    */
    public function getSkipVerification(): ?bool {
        return $this->skipVerification;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('skipVerification', $this->getSkipVerification());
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
     * Sets the skipVerification property value. The skipVerification property
     * @param bool|null $value Value to set for the skipVerification property.
    */
    public function setSkipVerification(?bool $value): void {
        $this->skipVerification = $value;
    }

}
