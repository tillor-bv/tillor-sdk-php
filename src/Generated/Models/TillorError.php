<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Every error response. `code` follows the HTTP status; `data.domainCode` names the specific error.
*/
class TillorError extends ApiException implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TillorErrorData|null $data The data property
    */
    private ?TillorErrorData $data = null;
    
    /**
     * @var bool|null $defined The defined property
    */
    private ?bool $defined = null;
    
    /**
     * @var string|null $escapedCode The code property
    */
    private ?string $escapedCode = null;
    
    /**
     * @var string|null $escapedMessage The message property
    */
    private ?string $escapedMessage = null;
    
    /**
     * @var int|null $status The status property
    */
    private ?int $status = null;
    
    /**
     * Instantiates a new TillorError and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TillorError
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TillorError {
        return new TillorError();
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function escapedGetCode(): ?string {
        return $this->escapedCode;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function escapedGetMessage(): ?string {
        return $this->escapedMessage;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the data property value. The data property
     * @return TillorErrorData|null
    */
    public function getData(): ?TillorErrorData {
        return $this->data;
    }

    /**
     * Gets the defined property value. The defined property
     * @return bool|null
    */
    public function getDefined(): ?bool {
        return $this->defined;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'data' => fn(ParseNode $n) => $o->setData($n->getObjectValue([TillorErrorData::class, 'createFromDiscriminatorValue'])),
            'defined' => fn(ParseNode $n) => $o->setDefined($n->getBooleanValue()),
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getIntegerValue()),
        ];
    }

    /**
     * The primary error message.
     * @return string
    */
    public function getPrimaryErrorMessage(): string {
        return parent::getMessage();
    }

    /**
     * Gets the status property value. The status property
     * @return int|null
    */
    public function getStatus(): ?int {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('data', $this->getData());
        $writer->writeBooleanValue('defined', $this->getDefined());
        $writer->writeStringValue('code', $this->escapedGetCode());
        $writer->writeStringValue('message', $this->escapedGetMessage());
        $writer->writeIntegerValue('status', $this->getStatus());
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
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->escapedCode = $value;
    }

    /**
     * Sets the data property value. The data property
     * @param TillorErrorData|null $value Value to set for the data property.
    */
    public function setData(?TillorErrorData $value): void {
        $this->data = $value;
    }

    /**
     * Sets the defined property value. The defined property
     * @param bool|null $value Value to set for the defined property.
    */
    public function setDefined(?bool $value): void {
        $this->defined = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->escapedMessage = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param int|null $value Value to set for the status property.
    */
    public function setStatus(?int $value): void {
        $this->status = $value;
    }

}
