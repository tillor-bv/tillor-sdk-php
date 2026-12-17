<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=tillieMcpServer`.
*/
class EventLogWithRelations_tillieMcpServer implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var bool|null $enableNewTools The enableNewTools property
    */
    private ?bool $enableNewTools = null;
    
    /**
     * @var string|null $headerName The headerName property
    */
    private ?string $headerName = null;
    
    /**
     * @var string|null $headerValue The headerValue property
    */
    private ?string $headerValue = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastTestedAt The lastTestedAt property
    */
    private ?DateTime $lastTestedAt = null;
    
    /**
     * @var string|null $lastTestError The lastTestError property
    */
    private ?string $lastTestError = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new EventLogWithRelations_tillieMcpServer and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_tillieMcpServer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_tillieMcpServer {
        return new EventLogWithRelations_tillieMcpServer();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the enableNewTools property value. The enableNewTools property
     * @return bool|null
    */
    public function getEnableNewTools(): ?bool {
        return $this->enableNewTools;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'enableNewTools' => fn(ParseNode $n) => $o->setEnableNewTools($n->getBooleanValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'headerName' => fn(ParseNode $n) => $o->setHeaderName($n->getStringValue()),
            'headerValue' => fn(ParseNode $n) => $o->setHeaderValue($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastTestError' => fn(ParseNode $n) => $o->setLastTestError($n->getStringValue()),
            'lastTestedAt' => fn(ParseNode $n) => $o->setLastTestedAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the headerName property value. The headerName property
     * @return string|null
    */
    public function getHeaderName(): ?string {
        return $this->headerName;
    }

    /**
     * Gets the headerValue property value. The headerValue property
     * @return string|null
    */
    public function getHeaderValue(): ?string {
        return $this->headerValue;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastTestedAt property value. The lastTestedAt property
     * @return DateTime|null
    */
    public function getLastTestedAt(): ?DateTime {
        return $this->lastTestedAt;
    }

    /**
     * Gets the lastTestError property value. The lastTestError property
     * @return string|null
    */
    public function getLastTestError(): ?string {
        return $this->lastTestError;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('enableNewTools', $this->getEnableNewTools());
        $writer->writeStringValue('headerName', $this->getHeaderName());
        $writer->writeStringValue('headerValue', $this->getHeaderValue());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastTestedAt', $this->getLastTestedAt());
        $writer->writeStringValue('lastTestError', $this->getLastTestError());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the enableNewTools property value. The enableNewTools property
     * @param bool|null $value Value to set for the enableNewTools property.
    */
    public function setEnableNewTools(?bool $value): void {
        $this->enableNewTools = $value;
    }

    /**
     * Sets the headerName property value. The headerName property
     * @param string|null $value Value to set for the headerName property.
    */
    public function setHeaderName(?string $value): void {
        $this->headerName = $value;
    }

    /**
     * Sets the headerValue property value. The headerValue property
     * @param string|null $value Value to set for the headerValue property.
    */
    public function setHeaderValue(?string $value): void {
        $this->headerValue = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastTestedAt property value. The lastTestedAt property
     * @param DateTime|null $value Value to set for the lastTestedAt property.
    */
    public function setLastTestedAt(?DateTime $value): void {
        $this->lastTestedAt = $value;
    }

    /**
     * Sets the lastTestError property value. The lastTestError property
     * @param string|null $value Value to set for the lastTestError property.
    */
    public function setLastTestError(?string $value): void {
        $this->lastTestError = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Gets the knownTools property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getKnownTools(): mixed {
        return $this->additionalData['knownTools'] ?? null;
    }

    /**
     * Sets the knownTools property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the knownTools property.
    */
    public function setKnownTools(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['knownTools'] = $value;
    }

    /**
     * Gets the toolOverrides property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getToolOverrides(): mixed {
        return $this->additionalData['toolOverrides'] ?? null;
    }

    /**
     * Sets the toolOverrides property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the toolOverrides property.
    */
    public function setToolOverrides(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['toolOverrides'] = $value;
    }

}
