# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.39] - 2026-11-12
### Fixed
- Module upgrade on PrestaShop 9 failing because the shop context was restored without the shop ID
- Upgrade from 1.0.x to 2.0.x resetting the configured 3DS exemption type and amount to default values
- Build checkout payment option module names from the module name
- HTTP 500 error on checkout after uninstalling and reinstalling the module without clearing the cache

## [2.0.38] - 2026-14-10
### Fixed
- Issues regarding multistore
- Showing configuration fields when module is disabled
- Orders created by webhook without status and transaction
- Align PrestaShop module with marketplace standards and validation requirements

## [2.0.37] - 2026-24-09
### Fixed
- Voucher discounts being counted twice in payment validation when combined with quantity-based pricing.
### Added
- Enable/Disable save card option

## [2.0.36] - 2026-03-09
### Fixed
- Fix rounding of shopping cart line items sent in the payment request
### Changed
- Group all card payment options under a single payment button on the hosted checkout by default for new installations

## [2.0.35] - 2026-12-08
### Changed
- Regular maintenance updates to enhance the integrity and security of the integration
- Update the Sofinco payment method name on the checkout
### Fixed
- Fix Credit card and hosted checkout labels for non-default languages

## [2.0.34] - 2026-30-07
### Fixed
- Display correct payment method label on capture-confirmation state transition
- Add the module key

## [2.0.33] - 2026-17-07
### Fixed
- Calculate shipping cost for free shipping voucher
- Payments with Mealvouchers method when shipping is not free

## [2.0.32] - 2026-25-06
### Added
- Add showResultPage parameter

## [2.0.31] - 2026-09-06
### Fixed
- Fix Mealvouchers compatibility with Prestashop 9
- Fix CAWL logo

## [2.0.30] - 2026-08-05
### Fixed
- Fix CB logo

## [2.0.29] - 2026-30-04
### Fixed
- Fix one-cent payload total drift

## [2.0.28] - 2026-27-04
### Added
- Added module dependencies and compatibility with PrestaShop Validator

## [2.0.27] - 2026-15-04
### Fixed
- Remove CREATED operations from the operations display on the order details page
### Changed
- Correct display of payment method name for split payment transactions

## [2.0.26] - 2026-06-04
### Changed
- Separate shipping costs from product line items in the API request
- Update plugin title and description

## [2.0.25] - 2026-31-03
### Added
- Added: Support of Illicado payment method

## [2.0.24] - 2026-26-03
### Fixed
- Order incorrectly set to "Payment error" when delayed payment confirmation webhook arrives for an already created order

## [2.0.23] - 2026-10-03
### Added
- Deleting a consumer’s stored token from their account now also deletes the token on the payment platform

## [2.0.22] - 2026-26-02
### Updated
- Branding of Pledg changed to Sofinco

## [2.0.21] - 2026-26-01
### Improved
- Improve exemptions capabilities
### Fixed
- Fix checkout styling on mobile devices

## [2.0.20] - 2026-21-01
### Fixed
- Fix deprecated warnings on PHP 8.4
- Update SDK to 6.2.0

## [2.0.19] - 2025-26-12
### Added
- Fix incorrect tax calculation in webhook order creation

## [2.0.18] - 2025-22-12
### Improved
- Group all identical items in shopping cart details
### Fixed
- Correctly display transaction details in order after a manual capture has been triggered.

## [2.0.17] - 2025-05-12
### Improved
- Data mapping to flag correctly exemptions requests to 3-D Secure.

## [2.0.16] - 2025-02-12
### Added
- Add new payment method : Pledg
### Fixed
- Fix iFrame rendering on mobile phones
- Fix order total not being updated when customer adds or removes gift wrapping
- Change tokenizer preproduction URL to production

## [2.0.15] - 2025-14-11
### Fixed
- Fix being able to delete default logo when upgrading from earlier version

## [2.0.14] - 2025-13-11
### Added
- Add reverting to default logo in payment methods settings page

## [2.0.13] - 2025-30-10
### Changed
- Update configuration guidelines
- Fix transaction operations having wrong status
- Fix wrong price being recorded in database when non-default currency is used on checkout 
- Fix secret fields not being masked when wrong webhook key is entered

## [2.0.12] - 2025-14-10
### Added
- Add compatibility with PrestaShop 9
- Add masking for API credentials
- Fix showing Mealvouchers on hosted checkout
- Fix DB transaction caching
- Fix uninstall error

## [2.0.11] - 2025-28-08
### Added
- Add configuration to send webhook url in payloads

## [2.0.10] - 2025-22-08
### Changed
- Fix wrong shipping calculation upon clicking back and changing shipping carrier

## [2.0.9] - 2025-13-08
### Added
- Add null checking in liability/exemption chain

## [2.0.8] - 2025-11-08
### Added
- Add missing translations

## [2.0.7] - 2025-24-07
### Added
- Remove extension validation for template filename
- Implement omit order item details button and logic
- Fix order total webhook issue

## [2.0.6] - 2025-01-07
### Added
- Implement new payment method : Mealvouchers
- Implement new payment method : Chèque-Vacances Connect (CVCO)

## [2.0.5] - 2025-22-05
### Added
- Add compatibility with PrestaShop 8.2

## [2.0.4] - 2025-24-04
### Changed
- Update plugin translations

## [2.0.3] - 2025-31-03
### Added
- Add 3DS exemption types to the plugin

## [2.0.2] - 2025-21-03
### Changed
- Fix issue with submit button not being deactivated when card fields are not added on checkout

## [2.0.1] - 2025-25-02
### Changed
- Update payment gateway API base URL

## [2.0.0] - 2024-27-12
### Added

- Add compliance with PS 8
- Always return a 200 response to a webhook call

### Changed
- Update WebhookEventPresenter

### Fixed

- Fix amounts inside capture & refund blocks
- Fix ProductsType empty
- Fix fraud display
- Fix amount verification
- Fix lock in processor
