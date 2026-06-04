<?php

namespace App\Modules\Tracking\Enums;

enum TrackingStatus:string
{
    case CREATED = 'CREATED';

    case RECEIVED = 'RECEIVED';

    case PICKED_UP = 'PICKED_UP';

    case IN_TRANSIT = 'IN_TRANSIT';

    case AIRPORT_ORIGIN = 'AIRPORT_ORIGIN';

    case FLIGHT_SCHEDULED = 'FLIGHT_SCHEDULED';

    case IN_FLIGHT = 'IN_FLIGHT';

    case ARRIVED_DESTINATION = 'ARRIVED_DESTINATION';

    case CUSTOMS = 'CUSTOMS';

    case OUT_FOR_DELIVERY = 'OUT_FOR_DELIVERY';

    case DELIVERED = 'DELIVERED';

    case EXCEPTION = 'EXCEPTION';

    case RETURNED = 'RETURNED';

    case CANCELLED = 'CANCELLED';
}
