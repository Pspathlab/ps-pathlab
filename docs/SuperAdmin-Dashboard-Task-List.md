# Super Admin Dashboard - Financial and Patient Analytics

## Objective

Add a responsive, secure super-admin dashboard showing financial performance and patient visit activity through summary cards and charts.

## Scope

### Financial Management

- [ ] Create a financial summary section.
- [ ] Show today's collected income.
- [ ] Show this month's collected income.
- [ ] Show current year's collected income.
- [ ] Show pending and failed payment totals.
- [ ] Show refunds or cancelled-payment totals if supported by the data model.
- [ ] Add a period filter: Today, 7 Days, 30 Days, Month, Year, and Custom Range.
- [ ] Add an income chart for the selected period.
- [ ] Add a payment-method breakdown chart.
- [ ] Add a payment-status breakdown chart.
- [ ] Add a recent transactions or appointments table.
- [ ] Add export support for filtered financial data.

### Patient Analytics

- [ ] Create a patient summary section.
- [ ] Show total patients.
- [ ] Show patients added today.
- [ ] Show patients added this month.
- [ ] Show today's appointment/visit count.
- [ ] Show this month's appointment/visit count.
- [ ] Show per-day patient visits for the selected period.
- [ ] Show patient visits by month for the selected year.
- [ ] Add a line chart for daily visits.
- [ ] Add a bar chart for monthly visits.
- [ ] Add appointment-status breakdown.
- [ ] Add payment-status breakdown for visits.
- [ ] Add date and lab filters where applicable.

### Dashboard UX

- [ ] Make charts responsive across desktop, tablet, and mobile.
- [ ] Add loading, empty, and error states.
- [ ] Display currency using the application currency convention.
- [ ] Format chart dates consistently.
- [ ] Add tooltips and accessible chart labels.
- [ ] Preserve selected filters when the page refreshes or reloads.
- [ ] Avoid exposing dashboard data to users without super-admin access.

## Recommended Data Definitions

### Collected Income

Include appointments where:

- `payment_status = paid`
- Revenue should use `appointments.total_price`
- The income date should be `appointments.updated_at` or a dedicated payment timestamp

Do not use `total_price` for pending or cancelled appointments.

### Patient Visit

Count each appointment that represents a real patient visit.

Use `appointments.created_at` for registration-of-visit reporting unless a visit date must be based on `preferred_date`.

A recommended default is:

- Daily chart: appointments grouped by `preferred_date`
- Patient registrations: patients grouped by `patients.created_at`
- Revenue chart: paid appointments grouped by payment date

### Duplicate and Cancellation Handling

- [ ] Define whether cancelled appointments are excluded.
- [ ] Define whether duplicate appointments count as separate visits.
- [ ] Define whether a patient should count once per day.
- [ ] Document which appointment statuses are considered completed, pending, cancelled, or visited.

## Existing Models and Fields

Use existing application models and tables:

- `App\Models\Patient`
  - `id`
  - `created_at`
- `App\Models\Appointment`
  - `patient_id`
  - `preferred_date`
  - `total_price`
  - `payment_method`
  - `payment_status`
  - `appointment_status`
  - `created_at`
  - `updated_at`
- `App\Models\Lab`
- `App\Models\User`

## Implementation Tasks

### 1. Analytics Queries

- [ ] Create `App\Services\SuperAdminDashboardService` for grouped analytics.
- [ ] Add paid-income aggregation by day, month, and year.
- [ ] Add payment status and payment method aggregation.
- [ ] Add patient registration aggregation by day and month.
- [ ] Add appointment/visit aggregation by day and month.
- [ ] Add optional lab and date-range filters.
- [ ] Centralize status and date definitions in constants or configuration.

### 2. Chart Data

- [ ] Create a chart data DTO or array structure for consistent widget inputs.
- [ ] Fill missing dates/months with zero values.
- [ ] Avoid timezone boundary bugs by using the application timezone consistently.
- [ ] Define chart labels and dataset names.
- [ ] Cache expensive dashboard aggregates where appropriate.
- [ ] Add cache invalidation after payment or appointment changes.

### 3. Filament Widgets

- [ ] Create a financial summary stats widget.
- [ ] Create an income line or area chart widget.
- [ ] Create a payment-method doughnut chart widget.
- [ ] Create a patient/visit summary stats widget.
- [ ] Create a daily visit line chart widget.
- [ ] Create a monthly visit bar chart widget.
- [ ] Register widgets on the super-admin dashboard.
- [ ] Restrict widgets to super administrators or authorized dashboard roles.

### 4. Dashboard Page

- [ ] Replace the dashboard's empty widget configuration in `app/Filament/Pages/Dashboard.php`.
- [ ] Add shared period filters.
- [ ] Add chart layout sections for finance and patient activity.
- [ ] Retain the existing announcement and dashboard reply functionality.
- [ ] Add a finance table or drill-down for detailed records.

### 5. Security

- [ ] Verify access with `super_admin` and the existing Filament gate.
- [ ] Confirm dashboard queries cannot leak patient or payment details.
- [ ] Restrict export routes to authorized users.
- [ ] Prevent unauthorized custom date ranges or filters.
- [ ] Log or audit financial exports if required.

### 6. Testing

- [ ] Test today's, monthly, and yearly income totals.
- [ ] Test pending, paid, failed, and cancelled payment states.
- [ ] Test months with no appointments.
- [ ] Test date ranges crossing month and year boundaries.
- [ ] Test timezone boundaries.
- [ ] Test patient count and visit count independently.
- [ ] Test the same patient with multiple appointments.
- [ ] Test role-based widget visibility.
- [ ] Test chart payload and export output.

## Acceptance Criteria

- A super administrator can open the dashboard and see financial and patient analytics.
- Income totals match paid appointment records for the selected period.
- Daily and monthly visit totals reconcile with appointment records.
- Missing days and months appear as zero instead of being omitted.
- Charts update when filters change.
- The dashboard remains responsive and readable on small screens.
- Unauthorized users cannot access or export dashboard analytics.
- Existing admin announcements continue to work.

## Suggested Implementation Order

1. Define financial and visit metrics.
2. Build and test analytics queries.
3. Create summary widgets.
4. Add daily and monthly charts.
5. Add filters and payment breakdown charts.
6. Add financial table and export.
7. Apply authorization and cache controls.
8. Run full dashboard tests.
