<?php

namespace Tillor\Generated\ApiKeys\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApiKeysPutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ApiKeysPutRequestBody_organizationIds|null $organizationIds The organizationIds property
    */
    private ?ApiKeysPutRequestBody_organizationIds $organizationIds = null;
    
    /**
     * @var ApiKeysPutRequestBody_scopes|null $scopes The scopes property
    */
    private ?ApiKeysPutRequestBody_scopes $scopes = null;
    
    /**
     * Instantiates a new ApiKeysPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApiKeysPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApiKeysPutRequestBody {
        return new ApiKeysPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationIds' => fn(ParseNode $n) => $o->setOrganizationIds($n->getObjectValue([ApiKeysPutRequestBody_organizationIds::class, 'createFromDiscriminatorValue'])),
            'scopes' => fn(ParseNode $n) => $o->setScopes($n->getObjectValue([ApiKeysPutRequestBody_scopes::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationIds property value. The organizationIds property
     * @return ApiKeysPutRequestBody_organizationIds|null
    */
    public function getOrganizationIds(): ?ApiKeysPutRequestBody_organizationIds {
        return $this->organizationIds;
    }

    /**
     * Gets the scopes property value. The scopes property
     * @return ApiKeysPutRequestBody_scopes|null
    */
    public function getScopes(): ?ApiKeysPutRequestBody_scopes {
        return $this->scopes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('organizationIds', $this->getOrganizationIds());
        $writer->writeObjectValue('scopes', $this->getScopes());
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationIds property value. The organizationIds property
     * @param ApiKeysPutRequestBody_organizationIds|null $value Value to set for the organizationIds property.
    */
    public function setOrganizationIds(?ApiKeysPutRequestBody_organizationIds $value): void {
        $this->organizationIds = $value;
    }

    /**
     * Sets the scopes property value. The scopes property
     * @param ApiKeysPutRequestBody_scopes|null $value Value to set for the scopes property.
    */
    public function setScopes(?ApiKeysPutRequestBody_scopes $value): void {
        $this->scopes = $value;
    }

}
