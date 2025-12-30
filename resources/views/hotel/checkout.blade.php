<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-out - {{ $reservation->reservation_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-dark: #3730a3;
            --secondary-color: #64748b;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --light-bg: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-primary);
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
        }

        .main-container {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            padding: 2rem 0;
            position: relative;
        }

        .main-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 25% 25%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow:
                var(--shadow-lg),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), #8b5cf6, var(--primary-color));
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                background-position: -200% 0;
            }

            50% {
                background-position: 200% 0;
            }
        }

        .page-title {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-title i {
            color: var(--primary-color);
            font-size: 1.75rem;
        }

        .btn-back {
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            color: var(--text-secondary);
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: var(--light-bg);
            transform: translateY(-1px);
        }

        .info-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 50%, #7c3aed 100%);
            color: white;
            border-radius: var(--radius-xl);
            margin-bottom: 2rem;
            overflow: hidden;
            box-shadow:
                var(--shadow-lg),
                0 20px 40px rgba(79, 70, 229, 0.3);
            position: relative;
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow:
                var(--shadow-lg),
                0 25px 50px rgba(79, 70, 229, 0.4);
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .info-card .card-body {
            padding: 2rem;
        }

        .info-section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            opacity: 0.95;
        }

        .info-item {
            margin-bottom: 1rem;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: 500;
            opacity: 0.8;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 500;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .main-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                var(--shadow-md),
                0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .main-card:hover {
            transform: translateY(-1px);
            box-shadow:
                var(--shadow-lg),
                0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .main-card:hover::before {
            opacity: 1;
        }

        .card-header-custom {
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.8), rgba(241, 245, 249, 0.8));
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            padding: 1.75rem;
            position: relative;
        }

        .card-header-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1.75rem;
            right: 1.75rem;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
            opacity: 0.3;
        }

        .card-title-custom {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title-custom i {
            color: var(--primary-color);
            font-size: 1.125rem;
        }

        .billing-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.75rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            transition: all 0.3s ease;
            position: relative;
        }

        .billing-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--primary-color);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .billing-item:last-child {
            border-bottom: none;
        }

        .billing-item:hover {
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.8), rgba(241, 245, 249, 0.8));
            transform: translateX(4px);
        }

        .billing-item:hover::before {
            transform: scaleY(1);
        }

        .billing-item-main {
            flex: 1;
        }

        .billing-item-title {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .billing-item-description {
            color: var(--text-secondary);
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .billing-item-amount {
            font-weight: 600;
            font-size: 1.125rem;
            color: var(--text-primary);
            margin-left: 1rem;
            text-align: right;
        }

        .billing-item-amount.positive {
            color: var(--danger-color);
        }

        .billing-item-amount.negative {
            color: var(--success-color);
        }

        .billing-item-amount.neutral {
            color: var(--text-secondary);
        }

        .total-row {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0 -1px -1px -1px;
            padding: 2rem 1.5rem;
            border-radius: 0 0 var(--radius-xl) var(--radius-xl);
        }

        .total-row .billing-item-amount {
            color: white;
            font-size: 1.5rem;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                var(--shadow-lg),
                0 12px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: sticky;
            top: 2rem;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-2px);
            box-shadow:
                var(--shadow-lg),
                0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .form-section-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-section-title i {
            color: var(--primary-color);
            font-size: 1rem;
        }

        .form-control {
            border: 2px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--radius-md);
            padding: 0.875rem 1.25rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            font-weight: 500;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow:
                0 0 0 3px rgba(79, 70, 229, 0.15),
                0 4px 12px rgba(79, 70, 229, 0.1);
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-text {
            color: var(--text-secondary);
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .invalid-feedback {
            color: var(--danger-color);
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: var(--radius-md);
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 4px 14px rgba(79, 70, 229, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow:
                0 8px 25px rgba(79, 70, 229, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:active {
            transform: translateY(0);
            box-shadow:
                0 2px 8px rgba(79, 70, 229, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--radius-md);
            padding: 1rem 2rem;
            font-weight: 500;
            font-size: 0.875rem;
            color: var(--text-secondary);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-secondary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(79, 70, 229, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .btn-secondary-custom:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: rgba(79, 70, 229, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
        }

        .btn-secondary-custom:hover::before {
            left: 100%;
        }

        .btn-outline-custom {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--radius-sm);
            padding: 0.625rem 1rem;
            font-weight: 500;
            font-size: 0.75rem;
            color: var(--text-secondary);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(79, 70, 229, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: rgba(79, 70, 229, 0.05);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.15);
        }

        .btn-outline-custom:hover::before {
            left: 100%;
        }

        .quick-actions-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                var(--shadow-md),
                0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
        }

        .quick-actions-card:hover {
            transform: translateY(-1px);
            box-shadow:
                var(--shadow-lg),
                0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .payment-info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .payment-info-item:last-child {
            border-bottom: none;
        }

        .payment-info-label {
            font-weight: 500;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .payment-info-value {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .difference-positive {
            color: var(--danger-color);
        }

        .difference-negative {
            color: var(--success-color);
        }

        .badge-payment {
            background: var(--warning-color);
            color: white;
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem 0;
            }

            .page-header {
                padding: 1.75rem 1.5rem;
                margin-bottom: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .info-card .card-body {
                padding: 1.75rem;
            }

            .billing-item {
                padding: 1.25rem 1rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .billing-item:hover {
                transform: translateX(0);
            }

            .billing-item-amount {
                margin-left: 0;
                align-self: flex-end;
            }

            .total-row {
                padding: 1.75rem 1rem;
            }

            .form-card {
                position: static;
                margin-top: 1.5rem;
            }

            .btn-primary-custom,
            .btn-secondary-custom {
                padding: 0.875rem 1.5rem;
                font-size: 0.875rem;
            }
        }

        @media print {
            body {
                background: white;
            }

            .main-container {
                background: white;
                padding: 0;
            }

            .page-header,
            .form-card,
            .quick-actions-card {
                display: none;
            }

            .main-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Header -->
                    <div class="page-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <h1 class="page-title">
                                <i class="fas fa-sign-out-alt"></i>
                                Hotel Check-out
                            </h1>
                            <a href="{{ route('reservations.my') }}" class="btn-back">
                                <i class="fas fa-arrow-left"></i>
                                Back to Reservations
                            </a>
                        </div>
                    </div>

                    <!-- Reservation Info Card -->
                    <div class="info-card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                                    <h5 class="info-section-title">Reservation Details</h5>
                                    <div class="info-item">
                                        <div class="info-label">Code</div>
                                        <div class="info-value">{{ $reservation->reservation_code }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Guest</div>
                                        <div class="info-value">{{ $reservation->guest_name }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Room</div>
                                        <div class="info-value">{{ $reservation->room->room_type }}
                                            ({{ $reservation->room->room_number }})</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Check-in</div>
                                        <div class="info-value">{{ $reservation->check_in->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <h5 class="info-section-title">Stay Information</h5>
                                    <div class="info-item">
                                        <div class="info-label">Scheduled Check-out</div>
                                        <div class="info-value">{{ $reservation->check_out->format('d M Y') }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Guests</div>
                                        <div class="info-value">{{ $reservation->number_of_guests }} person(s)</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Status</div>
                                        <div class="info-value">
                                            <span class="status-badge">
                                                <i class="fas fa-check-circle"></i>
                                                Checked In
                                            </span>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Rate</div>
                                        <div class="info-value">Rp
                                            {{ number_format($reservation->room->price_per_night, 0, ',', '.') }} /
                                            night
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Billing Summary -->
                        <div class="col-lg-8 col-md-12">
                            <div class="main-card">
                                <div class="card-header-custom">
                                    <h5 class="card-title-custom">
                                        <i class="fas fa-calculator"></i>
                                        Billing Summary
                                    </h5>
                                </div>
                                <div class="card-body p-0">
                                    <!-- Base Charges -->
                                    <div class="billing-item">
                                        <div class="billing-item-main">
                                            <div class="billing-item-title">
                                                Room Charge ({{ $billingInfo['nights_stayed'] }}
                                                night{{ $billingInfo['nights_stayed'] > 1 ? 's' : '' }})
                                            </div>
                                            <div class="billing-item-description">
                                                {{ $billingInfo['check_in_date']->format('d M Y') }} -
                                                {{ $billingInfo['actual_check_out']->format('d M Y') }}
                                            </div>
                                        </div>
                                        <div class="billing-item-amount">
                                            Rp {{ number_format($billingInfo['base_room_charge'], 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <!-- Late Check-out Fee -->
                                    @if($billingInfo['late_checkout_fee'] > 0)
                                        <div class="billing-item">
                                            <div class="billing-item-main">
                                                <div class="billing-item-title">Late Check-out Fee</div>
                                                <div class="billing-item-description">
                                                    After {{ $billingInfo['scheduled_check_out']->format('d M Y H:i') }}
                                                </div>
                                            </div>
                                            <div class="billing-item-amount positive">
                                                + Rp {{ number_format($billingInfo['late_checkout_fee'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Early Checkout Discount -->
                                    @if($billingInfo['early_checkout_discount'] > 0)
                                        <div class="billing-item">
                                            <div class="billing-item-main">
                                                <div class="billing-item-title">Early Check-out Discount</div>
                                                <div class="billing-item-description">
                                                    {{ $billingInfo['scheduled_check_out']->diffInDays($billingInfo['actual_check_out']->copy()->endOfDay()) }}
                                                    night(s) saved
                                                </div>
                                            </div>
                                            <div class="billing-item-amount negative">
                                                - Rp
                                                {{ number_format($billingInfo['early_checkout_discount'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Additional Charges -->
                                    @if($billingInfo['additional_charges'] > 0)
                                        <div class="billing-item">
                                            <div class="billing-item-main">
                                                <div class="billing-item-title">Additional Charges</div>
                                                @if($billingInfo['additional_charges_description'])
                                                    <div class="billing-item-description">
                                                        {{ $billingInfo['additional_charges_description'] }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="billing-item-amount positive">
                                                + Rp {{ number_format($billingInfo['additional_charges'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Service Charge -->
                                    <div class="billing-item">
                                        <div class="billing-item-main">
                                            <div class="billing-item-title">Service Charge (10%)</div>
                                        </div>
                                        <div class="billing-item-amount neutral">
                                            + Rp {{ number_format($billingInfo['service_charge'], 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <!-- Tax -->
                                    <div class="billing-item">
                                        <div class="billing-item-main">
                                            <div class="billing-item-title">VAT (11%)</div>
                                        </div>
                                        <div class="billing-item-amount neutral">
                                            + Rp {{ number_format($billingInfo['tax_amount'], 0, ',', '.') }}
                                        </div>
                                    </div>

                                    <!-- Total -->
                                    <div class="billing-item total-row">
                                        <div class="billing-item-main">
                                            <div class="billing-item-title" style="color: white; margin: 0;">TOTAL
                                                AMOUNT</div>
                                        </div>
                                        <div class="billing-item-amount">
                                            Rp {{ number_format($billingInfo['final_amount'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Summary -->
                            <div class="main-card">
                                <div class="card-header-custom">
                                    <h6 class="card-title-custom" style="font-size: 1.125rem;">
                                        <i class="fas fa-credit-card"></i>
                                        Payment Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="payment-info-item">
                                                <span class="payment-info-label">Original Amount:</span>
                                                <span class="payment-info-value">Rp
                                                    {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="payment-info-item">
                                                <span class="payment-info-label">Final Amount:</span>
                                                <span class="payment-info-value">Rp
                                                    {{ number_format($billingInfo['final_amount'], 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-info-item">
                                                <span class="payment-info-label">Difference:</span>
                                                <span
                                                    class="payment-info-value {{ $billingInfo['final_amount'] > $reservation->total_price ? 'difference-positive' : 'difference-negative' }}">
                                                    Rp
                                                    {{ number_format($billingInfo['final_amount'] - $reservation->total_price, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div class="payment-info-item">
                                                <span class="payment-info-label">Payment Status:</span>
                                                <span
                                                    class="badge-payment">{{ ucfirst($reservation->payment_status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Check-out Form -->
                        <div class="col-lg-4 col-md-12">
                            <div class="form-card">
                                <div class="card-header-custom">
                                    <h6 class="form-section-title">
                                        <i class="fas fa-clipboard-check"></i>
                                        Process Check-out
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.checkout.process', $reservation->id) }}"
                                        method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="actual_check_out" class="form-label">Actual Check-out Time
                                                *</label>
                                            <input type="datetime-local"
                                                class="form-control @error('actual_check_out') is-invalid @enderror"
                                                id="actual_check_out" name="actual_check_out"
                                                value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                            @error('actual_check_out')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="additional_charges" class="form-label">Additional Charges
                                                (Rp)</label>
                                            <input type="number"
                                                class="form-control @error('additional_charges') is-invalid @enderror"
                                                id="additional_charges" name="additional_charges" min="0" step="1000"
                                                value="0">
                                            <div class="form-text">e.g., minibar, room service, damage fees</div>
                                            @error('additional_charges')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="additional_charges_description" class="form-label">Additional
                                                Charges Description</label>
                                            <textarea
                                                class="form-control @error('additional_charges_description') is-invalid @enderror"
                                                id="additional_charges_description"
                                                name="additional_charges_description" rows="2"
                                                placeholder="Describe additional charges..."></textarea>
                                            @error('additional_charges_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                                id="notes" name="notes" rows="3"
                                                placeholder="Any special notes about the stay..."></textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="d-grid gap-3">
                                            <button type="submit" class="btn-primary-custom">
                                                <i class="fas fa-check"></i>
                                                Complete Check-out
                                            </button>
                                            <a href="{{ route('admin.checkout.quick', $reservation->id) }}"
                                                class="btn-secondary-custom"
                                                onclick="return confirm('Are you sure you want to process quick check-out?')">
                                                <i class="fas fa-bolt"></i>
                                                Quick Check-out
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="quick-actions-card">
                                <div class="card-header-custom">
                                    <h6 class="form-section-title" style="font-size: 1rem;">
                                        <i class="fas fa-tools"></i>
                                        Quick Actions
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn-outline-custom" onclick="calculateBill()">
                                            <i class="fas fa-refresh"></i>
                                            Recalculate Bill
                                        </button>
                                        <button type="button" class="btn-outline-custom" onclick="printReceipt()">
                                            <i class="fas fa-print"></i>
                                            Print Receipt
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function calculateBill() {
            // This would make an AJAX call to recalculate the bill
            // For now, just reload the page
            location.reload();
        }

        function printReceipt() {
            window.print();
        }

        // Enhanced form interactions with visual feedback
        const additionalChargesInput = document.getElementById('additional_charges');
        if (additionalChargesInput) {
            additionalChargesInput.addEventListener('input', function () {
                const value = parseFloat(this.value) || 0;

                // Visual feedback for different charge amounts
                if (value > 0) {
                    this.style.borderColor = '#d97706';
                    this.style.backgroundColor = 'rgba(217, 119, 6, 0.05)';
                } else {
                    this.style.borderColor = 'rgba(226, 232, 240, 0.8)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
                }

                // You can implement real-time calculation here
                console.log('Additional charges changed:', value);
            });

            additionalChargesInput.addEventListener('focus', function () {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 0 0 3px rgba(79, 70, 229, 0.15)';
            });

            additionalChargesInput.addEventListener('blur', function () {
                this.style.transform = 'scale(1)';
            });
        }

        // Enhanced animations and interactions
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.main-card, .form-card, .quick-actions-card, .info-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px) scale(0.95)';
                card.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0) scale(1)';
                }, index * 150 + 200);
            });

            // Add floating animation to buttons
            const buttons = document.querySelectorAll('.btn-primary-custom, .btn-secondary-custom');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function () {
                    this.style.animation = 'float 2s ease-in-out infinite';
                });

                button.addEventListener('mouseleave', function () {
                    this.style.animation = '';
                });
            });

            // Enhanced form interactions
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function () {
                    this.parentElement.style.transform = 'scale(1.02)';
                    this.parentElement.style.transition = 'transform 0.2s ease';
                });

                control.addEventListener('blur', function () {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });

        // Add floating animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-4px); }
            }

            @keyframes pulse-glow {
                0%, 100% { box-shadow: 0 0 20px rgba(79, 70, 229, 0.3); }
                50% { box-shadow: 0 0 30px rgba(79, 70, 229, 0.6); }
            }

            .btn-primary-custom:focus {
                animation: pulse-glow 1.5s ease-in-out infinite;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>