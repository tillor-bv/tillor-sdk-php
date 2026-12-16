<?php

namespace Tillor\Generated\Orgs\Item\Realtime\Subscribe;

/**
 * Subscribe to organization realtime events via Server-Sent Events (SSE). Optionally filter by event types. Events are only delivered when the authenticated member has permission for that event type.
*/
class SubscribeRequestBuilderGetQueryParameters 
{
    /**
     * @var GetChannelQueryParameterType|null $channel 
    */
    public ?GetChannelQueryParameterType $channel = null;
    
    /**
     * @var string|null $events 
    */
    public ?string $events = null;
    
    /**
     * Instantiates a new SubscribeRequestBuilderGetQueryParameters and sets the default values.
     * @param GetChannelQueryParameterType|null $channel 
     * @param string|null $events 
    */
    public function __construct(?GetChannelQueryParameterType $channel = null, ?string $events = null) {
        $this->channel = $channel;
        $this->events = $events;
    }

}
