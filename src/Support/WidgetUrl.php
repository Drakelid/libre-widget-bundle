<?php

namespace Drakelid\NmsDashWidgets\Support;

use App\Models\Port;
use LibreNMS\Util\Url;

/** LibreNMS 26.12 replaced the device and port URL helpers with named routes. */
final class WidgetUrl
{
    public static function device(int $deviceId): string
    {
        return method_exists(Url::class, 'deviceUrl')
            ? Url::deviceUrl($deviceId)
            : route('device.overview', ['device' => $deviceId]);
    }

    public static function eventLog(int $deviceId): string
    {
        return method_exists(Url::class, 'deviceUrl')
            ? Url::deviceUrl($deviceId, ['tab' => 'logs', 'section' => 'eventlog'])
            : route('device.eventlog', ['device' => $deviceId]);
    }

    public static function bgp(int $deviceId): string
    {
        return method_exists(Url::class, 'deviceUrl')
            ? Url::deviceUrl($deviceId, ['tab' => 'routing', 'proto' => 'bgp'])
            : route('device.routing.bgp', ['device' => $deviceId]);
    }

    public static function temperature(int $deviceId): string
    {
        return method_exists(Url::class, 'deviceUrl')
            ? Url::deviceUrl($deviceId, ['tab' => 'health', 'metric' => 'temperature'])
            : route('device.health', ['device' => $deviceId, 'metric' => 'temperature']);
    }

    public static function port(Port $port): string
    {
        return method_exists(Url::class, 'portUrl')
            ? Url::portUrl($port)
            : route('device.port', ['device' => $port->device_id, 'port' => $port->port_id]);
    }

    public static function sensorGraph(string $type, int $sensorId): string
    {
        return url()->query('graphs', ['type' => $type, 'id' => $sensorId]);
    }
}
