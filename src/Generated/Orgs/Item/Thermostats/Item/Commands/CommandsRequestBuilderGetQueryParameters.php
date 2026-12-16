<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists a thermostat's commands and how far each is confirmed, newest first.
*/
class CommandsRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $attempts 
    */
    public ?float $attempts = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $evidence 
    */
    public ?string $evidence = null;
    
    /**
     * @var string|null $finishedAt 
    */
    public ?string $finishedAt = null;
    
    /**
     * @var string|null $firstSentAt 
    */
    public ?string $firstSentAt = null;
    
    /**
     * @var string|null $kind 
    */
    public ?string $kind = null;
    
    /**
     * @var string|null $lastError 
    */
    public ?string $lastError = null;
    
    /**
     * @var string|null $lastSentAt 
    */
    public ?string $lastSentAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $nextAttemptAt 
    */
    public ?string $nextAttemptAt = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $parameters 
    */
    public ?string $parameters = null;
    
    /**
     * @var string|null $payload 
    */
    public ?string $payload = null;
    
    /**
     * @var string|null $settingKey 
    */
    public ?string $settingKey = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * Instantiates a new CommandsRequestBuilderGetQueryParameters and sets the default values.
     * @param float|null $attempts 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $evidence 
     * @param string|null $finishedAt 
     * @param string|null $firstSentAt 
     * @param string|null $kind 
     * @param string|null $lastError 
     * @param string|null $lastSentAt 
     * @param int|null $limit 
     * @param string|null $nextAttemptAt 
     * @param int|null $page 
     * @param string|null $parameters 
     * @param string|null $payload 
     * @param string|null $settingKey 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $type 
    */
    public function __construct(?float $attempts = null, ?string $createdAt = null, ?string $createdById = null, ?array $escapedInclude = null, ?string $evidence = null, ?string $finishedAt = null, ?string $firstSentAt = null, ?string $kind = null, ?string $lastError = null, ?string $lastSentAt = null, ?int $limit = null, ?string $nextAttemptAt = null, ?int $page = null, ?string $parameters = null, ?string $payload = null, ?string $settingKey = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $type = null) {
        $this->attempts = $attempts;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->escapedInclude = $escapedInclude?? [];
        $this->evidence = $evidence;
        $this->finishedAt = $finishedAt;
        $this->firstSentAt = $firstSentAt;
        $this->kind = $kind;
        $this->lastError = $lastError;
        $this->lastSentAt = $lastSentAt;
        $this->limit = $limit;
        $this->nextAttemptAt = $nextAttemptAt;
        $this->page = $page;
        $this->parameters = $parameters;
        $this->payload = $payload;
        $this->settingKey = $settingKey;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->type = $type;
    }

}
