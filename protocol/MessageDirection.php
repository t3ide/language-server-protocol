<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocol;

enum MessageDirection: string
{
    case ClientToServer = 'clientToServer';
    case ServerToClient = 'serverToClient';
    case Both = 'both';
}
