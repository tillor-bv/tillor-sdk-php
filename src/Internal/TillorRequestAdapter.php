<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Microsoft\Kiota\Bundle\DefaultRequestAdapter;
use Psr\Http\Message\StreamInterface;

/**
 * @internal Kiota's adapter, except that an answer with a body Kiota could not read fails instead of
 * coming back as null. Kiota only parses a body by its Content-Type; the middleware labels a JSON body
 * that came without one, so what is left here is a body that is neither labelled nor JSON.
 */
final class TillorRequestAdapter extends DefaultRequestAdapter
{
    public function sendAsync(RequestInformation $requestInfo, array $targetCallable, ?array $errorMappings = null): Promise
    {
        return parent::sendAsync($requestInfo, $targetCallable, $errorMappings)->then(fn ($result) => $this->checked($requestInfo, $result));
    }

    public function sendCollectionAsync(RequestInformation $requestInfo, array $targetCallable, ?array $errorMappings = null): Promise
    {
        return parent::sendCollectionAsync($requestInfo, $targetCallable, $errorMappings)->then(fn ($result) => $this->checked($requestInfo, $result));
    }

    public function sendPrimitiveAsync(RequestInformation $requestInfo, string $primitiveType, ?array $errorMappings = null): Promise
    {
        $promise = parent::sendPrimitiveAsync($requestInfo, $primitiveType, $errorMappings);
        return $primitiveType === StreamInterface::class ? $promise : $promise->then(fn ($result) => $this->checked($requestInfo, $result));
    }

    public function sendPrimitiveCollectionAsync(RequestInformation $requestInfo, string $primitiveType, ?array $errorMappings = null): Promise
    {
        return parent::sendPrimitiveCollectionAsync($requestInfo, $primitiveType, $errorMappings)->then(fn ($result) => $this->checked($requestInfo, $result));
    }

    private function checked(RequestInformation $requestInfo, mixed $result): mixed
    {
        if ($result !== null) {
            return $result;
        }
        $context = $requestInfo->getRequestOptions()[RequestContext::class] ?? null;
        $response = $context instanceof RequestContext ? $context->response : null;
        if ($response === null || $response->hasHeader('Content-Type') || in_array($response->getStatusCode(), [204, 304], true)) {
            return null;
        }
        $body = $response->getBody();
        if ($body->isSeekable()) {
            $body->rewind();
        }
        $contents = $body->getContents();
        if ($contents === '') {
            return null;
        }
        $status = $response->getStatusCode();
        $error = new ApiException(sprintf(
            'The API answered %d with a body that has no Content-Type and is not JSON, so the SDK cannot read it: %s',
            $status,
            strlen($contents) > 200 ? substr($contents, 0, 200) . '...' : $contents,
        ));
        $error->setResponseStatusCode($status);
        $error->setResponseHeaders($response->getHeaders());
        throw $error;
    }
}
