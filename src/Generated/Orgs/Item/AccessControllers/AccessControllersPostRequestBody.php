<?php

namespace Tillor\Generated\Orgs\Item\AccessControllers;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessControllersPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessControllersPostRequestBody_accessMethodTypes>|null $accessMethodTypes The accessMethodTypes property
    */
    private ?array $accessMethodTypes = null;
    
    /**
     * @var array<AccessControllersPostRequestBody_accessPointLinks>|null $accessPointLinks The accessPointLinks property
    */
    private ?array $accessPointLinks = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AccessControllersPostRequestBody_commandConfig|null $commandConfig The commandConfig property
    */
    private ?AccessControllersPostRequestBody_commandConfig $commandConfig = null;
    
    /**
     * @var AccessControllersPostRequestBody_controllerType|null $controllerType The controllerType property
    */
    private ?AccessControllersPostRequestBody_controllerType $controllerType = null;
    
    /**
     * @var bool|null $isActive The isActive property
    */
    private ?bool $isActive = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * Instantiates a new AccessControllersPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setControllerType(new AccessControllersPostRequestBody_controllerType('KOOLE_KC80'));
        $this->setIsActive(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessControllersPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessControllersPostRequestBody {
        return new AccessControllersPostRequestBody();
    }

    /**
     * Gets the accessMethodTypes property value. The accessMethodTypes property
     * @return array<AccessControllersPostRequestBody_accessMethodTypes>|null
    */
    public function getAccessMethodTypes(): ?array {
        return $this->accessMethodTypes;
    }

    /**
     * Gets the accessPointLinks property value. The accessPointLinks property
     * @return array<AccessControllersPostRequestBody_accessPointLinks>|null
    */
    public function getAccessPointLinks(): ?array {
        return $this->accessPointLinks;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the commandConfig property value. The commandConfig property
     * @return AccessControllersPostRequestBody_commandConfig|null
    */
    public function getCommandConfig(): ?AccessControllersPostRequestBody_commandConfig {
        return $this->commandConfig;
    }

    /**
     * Gets the controllerType property value. The controllerType property
     * @return AccessControllersPostRequestBody_controllerType|null
    */
    public function getControllerType(): ?AccessControllersPostRequestBody_controllerType {
        return $this->controllerType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethodTypes' => fn(ParseNode $n) => $o->setAccessMethodTypes($n->getCollectionOfEnumValues(AccessControllersPostRequestBody_accessMethodTypes::class)),
            'accessPointLinks' => fn(ParseNode $n) => $o->setAccessPointLinks($n->getCollectionOfObjectValues([AccessControllersPostRequestBody_accessPointLinks::class, 'createFromDiscriminatorValue'])),
            'commandConfig' => fn(ParseNode $n) => $o->setCommandConfig($n->getObjectValue([AccessControllersPostRequestBody_commandConfig::class, 'createFromDiscriminatorValue'])),
            'controllerType' => fn(ParseNode $n) => $o->setControllerType($n->getEnumValue(AccessControllersPostRequestBody_controllerType::class)),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
        ];
    }

    /**
     * Gets the isActive property value. The isActive property
     * @return bool|null
    */
    public function getIsActive(): ?bool {
        return $this->isActive;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('accessMethodTypes', $this->getAccessMethodTypes());
        $writer->writeCollectionOfObjectValues('accessPointLinks', $this->getAccessPointLinks());
        $writer->writeObjectValue('commandConfig', $this->getCommandConfig());
        $writer->writeEnumValue('controllerType', $this->getControllerType());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodTypes property value. The accessMethodTypes property
     * @param array<AccessControllersPostRequestBody_accessMethodTypes>|null $value Value to set for the accessMethodTypes property.
    */
    public function setAccessMethodTypes(?array $value): void {
        $this->accessMethodTypes = $value;
    }

    /**
     * Sets the accessPointLinks property value. The accessPointLinks property
     * @param array<AccessControllersPostRequestBody_accessPointLinks>|null $value Value to set for the accessPointLinks property.
    */
    public function setAccessPointLinks(?array $value): void {
        $this->accessPointLinks = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the commandConfig property value. The commandConfig property
     * @param AccessControllersPostRequestBody_commandConfig|null $value Value to set for the commandConfig property.
    */
    public function setCommandConfig(?AccessControllersPostRequestBody_commandConfig $value): void {
        $this->commandConfig = $value;
    }

    /**
     * Sets the controllerType property value. The controllerType property
     * @param AccessControllersPostRequestBody_controllerType|null $value Value to set for the controllerType property.
    */
    public function setControllerType(?AccessControllersPostRequestBody_controllerType $value): void {
        $this->controllerType = $value;
    }

    /**
     * Sets the isActive property value. The isActive property
     * @param bool|null $value Value to set for the isActive property.
    */
    public function setIsActive(?bool $value): void {
        $this->isActive = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

}
