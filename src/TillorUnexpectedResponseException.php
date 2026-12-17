<?php

declare(strict_types=1);

namespace Tillor;

/**
 * The API answered with a success status but not with what the operation returns, such as a list
 * response without its `items`. getRawBody() has the body as it came.
 */
class TillorUnexpectedResponseException extends TillorApiException
{
}
