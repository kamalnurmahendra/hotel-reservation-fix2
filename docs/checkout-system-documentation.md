# Hotel Check-out System Documentation

## Overview

The hotel check-out system has been implemented with comprehensive billing calculations, database integration, and user-friendly interfaces. This system allows administrators to process guest check-outs with detailed billing breakdowns and automatic calculations.

## Features Implemented

### 1. Database Schema Enhancement

**New Fields Added to `reservations` Table:**

-   `checked_out_at` - Timestamp when guest actually checked out
-   `final_amount` - Final calculated amount guest needs to pay
-   `late_checkout_fee` - Additional fee for late check-out
-   `early_checkout_discount` - Discount for early check-out
-   `additional_charges` - Extra charges (minibar, room service, etc.)
-   `service_charge` - 10% service charge
-   `tax_amount` - 11% VAT
-   `checkout_details` - JSON field for additional checkout information
-   `checkout_processed_by` - ID of admin who processed the check-out

### 2. Billing Calculation Formulas

The system uses comprehensive calculation formulas to determine the final amount:

#### Base Calculation

```
Nights Stayed = check_in_date to actual_check_out_date
Base Room Charge = price_per_night × nights_stayed
```

#### Late Check-out Fee

```
if actual_check_out > scheduled_check_out:
    late_hours = actual_check_out - scheduled_check_out
    if late_hours ≤ 2 hours:
        late_checkout_fee = price_per_night × 0.5
    else:
        late_checkout_fee = price_per_night
```

#### Early Check-out Discount

```
if actual_check_out < scheduled_check_out:
    unused_nights = scheduled_check_out - actual_check_out
    early_checkout_discount = price_per_night × unused_nights × 0.5
```

#### Service Charge and Tax

```
subtotal = base_room_charge + late_checkout_fee + additional_charges + service_charge - early_checkout_discount
service_charge = (base_room_charge + additional_charges) × 0.10
tax_amount = subtotal × 0.11
final_amount = subtotal + tax_amount
```

### 3. Controller Methods

#### `checkOutForm($id)`

-   Shows the check-out form with billing breakdown
-   Validates user authorization
-   Calculates billing information
-   Accessible to both customers (view) and admins (process)

#### `processCheckOut(Request $request, $id)`

-   Processes the actual check-out
-   Applies all calculations
-   Updates reservation status to 'completed'
-   Admin-only functionality

#### `calculateCheckOutBill($reservation, $request = null)`

-   Core calculation method
-   Handles all billing scenarios
-   Returns detailed billing breakdown

#### `quickCheckOut($id)`

-   Processes immediate check-out
-   Uses current time for calculations
-   Admin-only functionality

#### `billingSummary($id)`

-   Returns JSON billing information
-   Useful for AJAX requests

### 4. Model Enhancements

**New Methods Added to Reservation Model:**

-   `isEligibleForCheckOut()` - Check if reservation can be checked out
-   `getFormattedCheckOutDetailsAttribute()` - Access checkout details
-   `getSavingsAttribute()` - Get early checkout savings
-   `getTotalChargesAttribute()` - Calculate total charges
-   `getStayDurationAttribute()` - Get actual stay duration
-   `getNightComparisonAttribute()` - Compare planned vs actual nights

**New Scopes:**

-   `completed()` - Filter completed reservations
-   `checkedIn()` - Filter checked-in reservations

### 5. Routes Configuration

**Customer Routes:**

-   `GET /customer/reservation/checkout/{id}` - View check-out form

**Admin Routes:**

-   `GET /admin/checkout/form/{id}` - Admin check-out form
-   `POST /admin/checkout/process/{id}` - Process check-out
-   `GET /admin/checkout/quick/{id}` - Quick check-out
-   `GET /admin/billing/summary/{id}` - Get billing summary

### 6. User Interface Features

**Check-out Form (`resources/views/hotel/checkout.blade.php`):**

-   Real-time billing breakdown
-   Interactive form for additional charges
-   Quick check-out option
-   Print functionality
-   Responsive design
-   Comprehensive error handling

**Billing Display:**

-   Base room charges
-   Late check-out fees (if applicable)
-   Early check-out discounts (if applicable)
-   Additional charges with descriptions
-   Service charges (10%)
-   VAT (11%)
-   Final total amount
-   Payment status information

## Usage Instructions

### For Administrators

1. **Access Check-out Form:**

    - Navigate to Admin Dashboard
    - Go to Reservations
    - Find checked-in reservation
    - Click "Check-out" or access directly via URL

2. **Process Check-out:**

    - Review billing calculation
    - Set actual check-out time
    - Add any additional charges
    - Provide descriptions for charges
    - Add notes if necessary
    - Submit the form

3. **Quick Check-out:**
    - For immediate processing
    - Uses current time as check-out time
    - No additional charges

### For Customers

-   Customers can view their check-out details
-   Final billing information is displayed
-   Payment status is shown

## Security Features

-   **Authorization Checks:** Only admins can process check-outs
-   **User Validation:** Customers can only view their own reservations
-   **CSRF Protection:** All forms include CSRF tokens
-   **Input Validation:** Comprehensive server-side validation

## Database Migration

Run the following command to apply the database changes:

```bash
php artisan migrate
```

## Configuration

### Rate Settings

The system uses the following rates (can be configured in the controller):

-   Service Charge: 10%
-   VAT: 11%
-   Late Check-out Fee: 50% of nightly rate (≤2 hours), 100% (>2 hours)
-   Early Check-out Discount: 50% of unused nights

### Time Handling

-   Uses Carbon for date/time calculations
-   Handles timezone considerations
-   Supports late and early check-out scenarios

## Error Handling

-   Validation errors are displayed inline
-   Authorization errors return 403 status
-   Missing reservations return 404 status
-   Database errors are logged

## Future Enhancements

Potential improvements that could be added:

1. Real-time AJAX billing calculations
2. Email notifications for check-out completion
3. Integration with payment gateways
4. Receipt generation and emailing
5. Reporting and analytics dashboard
6. Mobile-responsive admin interface
7. Integration with hotel management systems

## Files Modified/Created

1. **Database:**

    - `database/migrations/2025_12_30_123500_add_checkout_fields_to_reservations_table.php`

2. **Controllers:**

    - `app/Http/Controllers/ReservationController.php` (updated)

3. **Models:**

    - `app/Models/Reservation.php` (updated)

4. **Routes:**

    - `routes/web.php` (updated)

5. **Views:**

    - `resources/views/hotel/checkout.blade.php` (created)

6. **Documentation:**
    - `docs/checkout-system-documentation.md` (created)

## Testing

To test the check-out system:

1. Create a test reservation with 'checked_in' status
2. Access the check-out form as an admin
3. Test different scenarios:
    - On-time check-out
    - Late check-out
    - Early check-out
    - Additional charges
    - Quick check-out

## Support

For technical support or questions about the check-out system, refer to this documentation or contact the development team.
