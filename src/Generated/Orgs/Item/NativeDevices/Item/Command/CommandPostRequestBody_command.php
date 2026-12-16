<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item\Command;

use Microsoft\Kiota\Abstractions\Enum;

class CommandPostRequestBody_command extends Enum {
    public const IDENTIFY = "identify";
    public const RELOAD = "reload";
    public const UPDATE = "update";
    public const WAKE = "wake";
    public const SLEEP = "sleep";
    public const TEST_SLEEP = "testSleep";
    public const REBOOT = "reboot";
    public const TEST_SOUND = "testSound";
    public const PLAY_SOUND = "playSound";
    public const SCREENSHOT = "screenshot";
    public const NATIVE_UPDATE = "nativeUpdate";
}
