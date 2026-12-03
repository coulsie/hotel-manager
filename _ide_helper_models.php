<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string|null $user_role
 * @property string $action
 * @property string $module
 * @property string|null $target_label
 * @property string|null $details
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereModule($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereTargetLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserRole($value)
 */
	class AuditLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $receipt_number
 * @property int|null $room_id
 * @property int|null $order_id
 * @property int|null $event_ticket_id
 * @property int|null $space_booking_id
 * @property string $service_type
 * @property numeric $amount_paid
 * @property string $payment_method
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\EventTicket|null $eventTicket
 * @property-read \App\Models\Order|null $order
 * @property-read \App\Models\Room|null $room
 * @property-read \App\Models\SpaceBooking|null $spaceBooking
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereEventTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereReceiptNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereServiceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereSpaceBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereUpdatedAt($value)
 */
	class Billing extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property int $capacity
 * @property numeric $hourly_rate
 * @property numeric $half_day_rate
 * @property numeric $full_day_rate
 * @property string|null $equipments
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SpaceBooking> $bookings
 * @property-read int|null $bookings_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereEquipments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereFullDayRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereHalfDayRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereUpdatedAt($value)
 */
	class ConferenceSpace extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $company_id
 * @property string $full_name
 * @property string|null $phone
 * @property string|null $email
 * @property string $nationality
 * @property string $vip_level
 * @property string|null $preferences
 * @property string $id_type
 * @property string|null $id_card_number
 * @property string|null $address
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdCardNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereNationality($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer wherePreferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereVipLevel($value)
 */
	class Customer extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $show_id
 * @property string $title
 * @property string|null $description
 * @property string $performance_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ShowBooking> $bookings
 * @property-read int|null $bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EventTicket> $tickets
 * @property-read int|null $tickets_count
 * @property-read \App\Models\Show|null $venue
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event wherePerformanceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereShowId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereUpdatedAt($value)
 */
	class Event extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $event_id
 * @property string $ticket_type
 * @property int $total_capacity
 * @property int $available_seats
 * @property numeric $price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Event|null $event
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereAvailableSeats($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereTicketType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereTotalCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EventTicket whereUpdatedAt($value)
 */
	class EventTicket extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $category
 * @property string $service_name
 * @property int $quantity
 * @property numeric $unit_price
 * @property numeric $total_amount
 * @property int|null $room_id
 * @property string|null $customer_name
 * @property string $work_status
 * @property string $payment_status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Room|null $room
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereCustomerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereServiceName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereWorkStatus($value)
 */
	class ExtraService extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $card_uid
 * @property string $security_token
 * @property int|null $room_id
 * @property string $stay_type
 * @property int $duration_days
 * @property int|null $duration_hours
 * @property string|null $expires_at
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereCardUid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereDurationHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereSecurityToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereStayType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MagneticCard whereUpdatedAt($value)
 */
	class MagneticCard extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property numeric $price
 * @property string $location_type
 * @property int $is_available
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereIsAvailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereLocationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereUpdatedAt($value)
 */
	class MenuItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $restaurant_table_id
 * @property int|null $room_id
 * @property numeric $total_amount
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\RestaurantTable|null $restaurantTable
 * @property-read \App\Models\Room|null $room
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereRestaurantTableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUpdatedAt($value)
 */
	class Order extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property int $menu_item_id
 * @property int $quantity
 * @property numeric $price_at_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereMenuItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem wherePriceAtOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereUpdatedAt($value)
 */
	class OrderItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $customer_id
 * @property int $room_id
 * @property \Illuminate\Support\Carbon $check_in_date
 * @property \Illuminate\Support\Carbon $check_out_date
 * @property int $nights
 * @property numeric $total_amount
 * @property numeric $deposit_paid
 * @property string $status
 * @property string|null $reminder_sent_at
 * @property string|null $provenance
 * @property string|null $destination
 * @property string|null $special_requests
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Customer|null $customer
 * @property-read \App\Models\Room|null $room
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCheckInDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCheckOutDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereDepositPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereNights($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereProvenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereReminderSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereSpecialRequests($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereUpdatedAt($value)
 */
	class Reservation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $number
 * @property string $location_type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereLocationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereUpdatedAt($value)
 */
	class RestaurantTable extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $number
 * @property string $type
 * @property string $status
 * @property numeric $price_per_night
 * @property numeric $hourly_rate
 * @property int $allow_hourly
 * @property string|null $image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MagneticCard> $magneticCards
 * @property-read int|null $magnetic_cards_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Order> $orders
 * @property-read int|null $orders_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ShowBooking> $showBookings
 * @property-read int|null $show_bookings_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereAllowHourly($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room wherePricePerNight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereUpdatedAt($value)
 */
	class Room extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $room_id
 * @property int|null $magnetic_card_id
 * @property string $action
 * @property string $scanned_at
 * @property-read \App\Models\MagneticCard|null $magneticCard
 * @property-read \App\Models\Room|null $room
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereMagneticCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereScannedAt($value)
 */
	class RoomAccessLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $category
 * @property string $name
 * @property numeric $price
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereUpdatedAt($value)
 */
	class ServiceCatalog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int $total_capacity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Event> $events
 * @property-read int|null $events_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereTotalCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereUpdatedAt($value)
 */
	class Show extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $show_id
 * @property int|null $event_id
 * @property int|null $user_id
 * @property string|null $customer_name
 * @property int|null $room_id
 * @property string|null $seat_number
 * @property string $ticket_type
 * @property numeric $amount_paid
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Event|null $event
 * @property-read \App\Models\Show|null $venue
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereCustomerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereSeatNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereShowId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereTicketType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereUserId($value)
 */
	class ShowBooking extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $space_id
 * @property int|null $company_id
 * @property int|null $room_id
 * @property string $client_name
 * @property string|null $client_phone
 * @property string $booking_date
 * @property string $start_time
 * @property string $end_time
 * @property string $pricing_type
 * @property int $attendees
 * @property numeric $total_amount
 * @property numeric $amount_paid
 * @property string $payment_status
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Billing> $billings
 * @property-read int|null $billings_count
 * @property-read \App\Models\Room|null $room
 * @property-read \App\Models\ConferenceSpace|null $space
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereAttendees($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereBookingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereClientName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereClientPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking wherePricingType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereRoomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereSpaceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereUpdatedAt($value)
 */
	class SpaceBooking extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $teams
 * @property-read int|null $teams_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User team($teams, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTeam($teams)
 */
	class User extends \Eloquent {}
}

