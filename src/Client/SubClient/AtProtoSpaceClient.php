<?php

declare(strict_types=1);

namespace Revolution\Bluesky\Client\SubClient;

use Illuminate\Support\Traits\Conditionable;
use Illuminate\Support\Traits\Macroable;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Managedspace;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Memberspace;
use Revolution\AtProto\Lexicon\Contracts\Com\Atproto\Space;
use Revolution\Bluesky\Client\Concerns\ComAtprotoManagedspace;
use Revolution\Bluesky\Client\Concerns\ComAtprotoMemberspace;
use Revolution\Bluesky\Client\Concerns\ComAtprotoSpace;
use Revolution\Bluesky\Client\HasHttp;
use Revolution\Bluesky\Contracts\XrpcClient;

class AtProtoSpaceClient implements Managedspace, Memberspace, Space, XrpcClient
{
    use ComAtprotoManagedspace;
    use ComAtprotoMemberspace;
    use ComAtprotoSpace;
    use Conditionable;
    use HasHttp;
    use Macroable;
}
