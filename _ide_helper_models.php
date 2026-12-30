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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereHotelId($value)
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
 * @property int|null $hotel_id
 * @property int|null $invoice_id
 * @property string $receipt_number
 * @property int|null $room_id
 * @property int|null $order_id
 * @property int|null $event_ticket_id
 * @property int|null $space_booking_id
 * @property string $service_type
 * @property numeric $amount_paid
 * @property string $payment_method
 * @property string $currency_code
 * @property numeric $exchange_rate
 * @property numeric|null $foreign_amount
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\EventTicket|null $eventTicket
 * @property-read \App\Models\Invoice|null $invoice
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\IssuedTicket> $issuedTickets
 * @property-read int|null $issued_tickets_count
 * @property-read \App\Models\Order|null $order
 * @property-read \App\Models\Room|null $room
 * @property-read \App\Models\SpaceBooking|null $spaceBooking
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereCurrencyCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereEventTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereExchangeRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereForeignAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Billing whereInvoiceId($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ConferenceSpace whereHotelId($value)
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
 * @property int $hotel_id
 * @property int|null $company_id
 * @property string $full_name
 * @property string|null $phone
 * @property string|null $email
 * @property string $nationality
 * @property string $vip_level
 * @property int $loyalty_points
 * @property numeric $loyalty_discount
 * @property string|null $preferences
 * @property string $id_type
 * @property string|null $id_card_number
 * @property string|null $id_front_path
 * @property string|null $id_back_path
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdBackPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdCardNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdFrontPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereIdType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereLoyaltyDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Customer whereLoyaltyPoints($value)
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
 * @property int $hotel_id
 * @property int $show_id
 * @property string $title
 * @property string|null $description
 * @property string $performance_date
 * @property int $is_archived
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereIsArchived($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExtraService whereHotelId($value)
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
 * @property string $name
 * @property string $city
 * @property string|null $phone
 * @property string|null $email
 * @property string $deployment_mode
 * @property string $plan_type
 * @property int $monthly_fee
 * @property int $max_rooms
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property string|null $machine_fingerprint
 * @property string|null $license_key
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\HotelPayment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereDeploymentMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereLicenseKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereMachineFingerprint($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereMaxRooms($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereMonthlyFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel wherePlanType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Hotel whereUpdatedAt($value)
 */
	class Hotel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $hotel_id
 * @property string $receipt_number
 * @property int $months_count
 * @property int $amount
 * @property string $payment_method
 * @property string $currency_code
 * @property numeric $exchange_rate
 * @property numeric|null $foreign_amount
 * @property string|null $reference
 * @property \Illuminate\Support\Carbon $period_start
 * @property \Illuminate\Support\Carbon $period_end
 * @property string|null $notes
 * @property int|null $invoice_id
 * @property string|null $fne_reference
 * @property string|null $fne_qr_data
 * @property string|null $fne_token
 * @property string|null $fne_status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Hotel|null $hotel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereCurrencyCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereExchangeRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereFneQrData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereFneReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereFneStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereFneToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereForeignAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereMonthsCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment wherePeriodEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment wherePeriodStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereReceiptNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelPayment whereUpdatedAt($value)
 */
	class HotelPayment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $hotel_id
 * @property string $hotel_name
 * @property string|null $address
 * @property array<array-key, mixed>|null $phones
 * @property string|null $email
 * @property string|null $website
 * @property string|null $logo
 * @property string|null $ncc
 * @property string|null $rccm
 * @property numeric $vat_rate
 * @property numeric $eur_rate
 * @property numeric $usd_rate
 * @property numeric $gbp_rate
 * @property numeric $tourist_tax_per_night
 * @property int $ticket_retention_days
 * @property array<array-key, mixed>|null $bank_accounts
 * @property bool $fne_enabled
 * @property string $fne_mode
 * @property string|null $fne_api_url
 * @property string|null $fne_api_key
 * @property string $fne_point_of_sale
 * @property bool $payment_gateway_enabled
 * @property string $payment_gateway_provider
 * @property string $payment_gateway_mode
 * @property string|null $payment_site_id
 * @property string|null $payment_api_key
 * @property string|null $payment_secret_key
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property numeric $cnps_employee_rate
 * @property numeric $cnps_ceiling
 * @property numeric $cnps_employer_retirement_rate
 * @property numeric $cnps_employer_pf_at_rate
 * @property numeric $cnps_pf_at_ceiling
 * @property numeric $fdfp_rate
 * @property numeric $its_ricf_per_part
 * @property string|null $its_brackets
 * @property-read string|null $logo_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereBankAccounts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCnpsCeiling($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCnpsEmployeeRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCnpsEmployerPfAtRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCnpsEmployerRetirementRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCnpsPfAtCeiling($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereEurRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFdfpRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFneApiKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFneApiUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFneEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFneMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereFnePointOfSale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereGbpRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereHotelName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereItsBrackets($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereItsRicfPerPart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereNcc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentApiKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentGatewayEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentGatewayMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentGatewayProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentSecretKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePaymentSiteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting wherePhones($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereRccm($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereTicketRetentionDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereTouristTaxPerNight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereUsdRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereVatRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HotelSetting whereWebsite($value)
 */
	class HotelSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $hotel_id
 * @property string $invoice_number
 * @property int|null $reservation_id
 * @property int|null $user_id
 * @property string|null $cashier_name
 * @property string $client_name
 * @property string|null $client_ncc
 * @property string|null $client_phone
 * @property string|null $client_email
 * @property string $invoice_type
 * @property numeric $subtotal_ht
 * @property numeric $tax_amount
 * @property numeric $tourist_tax
 * @property numeric $total_ttc
 * @property string $payment_method
 * @property string $fne_status
 * @property string|null $fne_reference
 * @property string|null $fne_token
 * @property string|null $fne_qr_data
 * @property string|null $fne_qr_image_path
 * @property string|null $fne_point_of_sale
 * @property \Illuminate\Support\Carbon|null $fne_certified_at
 * @property array<array-key, mixed>|null $fne_raw_response
 * @property string|null $fne_error_message
 * @property int|null $parent_invoice_id
 * @property bool $is_credit_note
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $cashier
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InvoiceItem> $items
 * @property-read int|null $items_count
 * @property-read Invoice|null $parentInvoice
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCashierName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientNcc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneCertifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneErrorMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFnePointOfSale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneQrData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneQrImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneRawResponse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFneToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereInvoiceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereInvoiceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereIsCreditNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereParentInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereReservationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereSubtotalHt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereTaxAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereTotalTtc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereTouristTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereUserId($value)
 */
	class Invoice extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $invoice_id
 * @property string|null $code
 * @property string $description
 * @property numeric $quantity
 * @property numeric $unit_price_ht
 * @property numeric $discount
 * @property array<array-key, mixed>|null $tax_codes
 * @property numeric $total_ht
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Invoice|null $invoice
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereTaxCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereTotalHt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereUnitPriceHt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereUpdatedAt($value)
 */
	class InvoiceItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $billing_id
 * @property int $event_ticket_id
 * @property string $ticket_code
 * @property string $holder_name
 * @property string $holder_phone
 * @property string|null $holder_email
 * @property \Illuminate\Support\Carbon|null $scanned_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Billing|null $billing
 * @property-read \App\Models\EventTicket|null $eventTicket
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereBillingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereEventTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereHolderEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereHolderName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereHolderPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereScannedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereTicketCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IssuedTicket whereUpdatedAt($value)
 */
	class IssuedTicket extends \Eloquent {}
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MenuItem whereHotelId($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereHotelId($value)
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
 * @property-read \App\Models\MenuItem|null $menuItem
 * @property-read \App\Models\Order|null $order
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
 * @property int $hotel_id
 * @property int $customer_id
 * @property int $room_id
 * @property int|null $company_id
 * @property int|null $referrer_id
 * @property \Illuminate\Support\Carbon $check_in_date
 * @property \Illuminate\Support\Carbon $check_out_date
 * @property int $nights
 * @property numeric $total_amount
 * @property numeric $deposit_paid
 * @property string $status
 * @property string|null $pre_checkin_token
 * @property string|null $pre_checked_in_at
 * @property string|null $estimated_arrival_time
 * @property string|null $corporate_settled_at
 * @property int|null $corporate_billing_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCorporateBillingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCorporateSettledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereDepositPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereEstimatedArrivalTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereNights($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation wherePreCheckedInAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation wherePreCheckinToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereProvenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereReferrerId($value)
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
 * @property int $hotel_id
 * @property string $number
 * @property string $location_type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RestaurantTable whereHotelId($value)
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
 * @property int $hotel_id
 * @property string $number
 * @property string $type
 * @property string $status
 * @property string $ac_power_state
 * @property int $target_temperature
 * @property string|null $iot_device_ip
 * @property numeric $price_per_night
 * @property numeric $hourly_rate
 * @property bool $allow_hourly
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereAcPowerState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereAllowHourly($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereIotDeviceIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room wherePricePerNight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereTargetTemperature($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Room whereUpdatedAt($value)
 */
	class Room extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoomAccessLog whereHotelId($value)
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
 * @property int $fiscal_year
 * @property string $tax_regime
 * @property string $regime_label
 * @property bool $vat_applicable
 * @property numeric $vat_rate
 * @property string $ca_tax_label
 * @property numeric $ca_tax_rate
 * @property int $monthly_payroll
 * @property numeric $cnps_rate
 * @property numeric $fdfp_rate
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereCaTaxLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereCaTaxRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereCnpsRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereFdfpRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereFiscalYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereMonthlyPayroll($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereRegimeLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereTaxRegime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereVatApplicable($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SaasFiscalConfig whereVatRate($value)
 */
	class SaasFiscalConfig extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceCatalog whereHotelId($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Show whereHotelId($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShowBooking whereHotelId($value)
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
 * @property int $hotel_id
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpaceBooking whereHotelId($value)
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
 * @property int|null $hotel_id
 * @property string|null $matricule
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property int $must_change_password
 * @property int $password_reset_requested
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereHotelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMatricule($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMustChangePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePasswordResetRequested($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTeam($teams)
 */
	class User extends \Eloquent {}
}

