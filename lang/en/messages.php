<?php

declare(strict_types=1);

return [
    'successfully'   => 'successfully',
    'not_found'   => 'not found',
    'unauthorized' => 'unauthorized',
    'validation' => 'validation error',
    'error' => 'unexpected error',
    'server_error' => 'server error',
    'bad_request' => 'bad request - invalid format or parameters',
    'forbidden' => 'forbidden - you do not have permission to access this resource',
    'method_not_allowed' => 'method not allowed - HTTP method is not supported for this endpoint',
    'not_acceptable' => 'not acceptable - response format is not supported',
    'request_timeout' => 'request timeout - request took too long to complete',
    'conflict' => 'conflict - data conflict occurred (e.g., duplicate entry)',
    'gone' => 'gone - resource is no longer available',
    'payload_too_large' => 'payload too large - file or body is too large',
    'unsupported_media_type' => 'unsupported media type - content-Type is not supported',
    'too_many_requests' => 'too many requests - rate limit exceeded',
    'not_implemented' => 'not implemented - feature is not yet implemented',
    'bad_gateway' => 'bad gateway - server received an invalid response from upstream server',
    'service_unavailable' => 'service unavailable - server is overloaded or under maintenance',
    'gateway_timeout' => 'gateway timeout - server did not receive a timely response from upstream server',
];
