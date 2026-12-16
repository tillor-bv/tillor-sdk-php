<?php

namespace Tillor\Generated;

use Microsoft\Kiota\Abstractions\ApiClientBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Serialization\Form\FormParseNodeFactory;
use Microsoft\Kiota\Serialization\Form\FormSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Json\JsonParseNodeFactory;
use Microsoft\Kiota\Serialization\Json\JsonSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Multipart\MultipartSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Text\TextParseNodeFactory;
use Microsoft\Kiota\Serialization\Text\TextSerializationWriterFactory;
use Tillor\Generated\Account\AccountRequestBuilder;
use Tillor\Generated\ApiKeys\ApiKeysRequestBuilder;
use Tillor\Generated\Landing\LandingRequestBuilder;
use Tillor\Generated\Map\MapRequestBuilder;
use Tillor\Generated\OauthClients\OauthClientsRequestBuilder;
use Tillor\Generated\Organizations\OrganizationsRequestBuilder;
use Tillor\Generated\Orgs\OrgsRequestBuilder;
use Tillor\Generated\Storage\StorageRequestBuilder;
use Tillor\Generated\Translations\TranslationsRequestBuilder;

/**
 * The main entry point of the SDK, exposes the configuration and the fluent API.
*/
class TillorApiClient extends BaseRequestBuilder 
{
    /**
     * The account property
    */
    public function account(): AccountRequestBuilder {
        return new AccountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The apiKeys property
    */
    public function apiKeys(): ApiKeysRequestBuilder {
        return new ApiKeysRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The landing property
    */
    public function landing(): LandingRequestBuilder {
        return new LandingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The map property
    */
    public function map(): MapRequestBuilder {
        return new MapRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The oauthClients property
    */
    public function oauthClients(): OauthClientsRequestBuilder {
        return new OauthClientsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The organizations property
    */
    public function organizations(): OrganizationsRequestBuilder {
        return new OrganizationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The orgs property
    */
    public function orgs(): OrgsRequestBuilder {
        return new OrgsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The storage property
    */
    public function storage(): StorageRequestBuilder {
        return new StorageRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The translations property
    */
    public function translations(): TranslationsRequestBuilder {
        return new TranslationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new TillorApiClient and sets the default values.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct(RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}');
        ApiClientBuilder::registerDefaultSerializer(JsonSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(TextSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(FormSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(MultipartSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(JsonParseNodeFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(TextParseNodeFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(FormParseNodeFactory::class);
        if (empty($this->requestAdapter->getBaseUrl())) {
            $this->requestAdapter->setBaseUrl('https://api.tillor.eu');
        }
        $this->pathParameters['baseurl'] = $this->requestAdapter->getBaseUrl();
    }

}
