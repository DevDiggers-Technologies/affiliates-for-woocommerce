=== Affiliates for WooCommerce - Affiliate Program, Referral Tracking & Commission Payouts ===
Contributors: DevDiggers
Plugin URI: https://devdiggers.com/product/woocommerce-affiliates/
Author: DevDiggers
Author URI: https://devdiggers.com/
Tags: affiliate, affiliates, affiliate program, affiliate marketing, referral program
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
WC requires at least: 9.0.0
WC tested up to: 11.2
Stable tag: 2.5.1
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Run your own affiliate marketing program in WooCommerce. Track referral links, calculate commissions, and pay affiliates from your own store.

== Description ==

Affiliates for WooCommerce is a [WooCommerce affiliate plugin](https://devdiggers.com/product/woocommerce-affiliates/) that turns your store into a self hosted affiliate program. People sign up as affiliates, share a referral link, and earn a commission when someone buys through it. You approve the affiliates, set the rate, and pay them when you are ready.

Everything runs inside WordPress. There is no external affiliate network taking a cut of each sale, and no monthly platform fee on top of what you already pay your affiliates.

Affiliates get their own dashboard inside the WooCommerce My Account page, so they can check earnings, build referral links, and enter payout details without emailing you.

https://youtu.be/rVReXAa54YU

= Quick links =

* [Live Demo](https://demo.devdiggers.com/woocommerce-affiliates-free/)
* [Pro Demo](https://demo.devdiggers.com/woocommerce-affiliates/)
* [Documentation](https://docs.devdiggers.com/woocommerce-affiliates/)
* [Free vs Pro comparison](https://devdiggers.com/product/woocommerce-affiliates/#free-vs-pro)

= How the referral tracking works =

1. An affiliate registers through your signup form and you approve them.
2. They generate a referral link for any page or product on your store.
3. A visitor clicks the link and a referral cookie is stored in their browser.
4. If that visitor orders before the cookie expires, the commission is recorded against the affiliate.
5. You review the commission list and record the payout.

= Why run the affiliate program on your own store =

Hosted affiliate platforms charge a subscription and usually a percentage of every tracked sale, so you pay twice for the same order. This plugin keeps the affiliate data, the commission rules, and the payout records in your own database.

Commission amounts are calculated from real WooCommerce order totals, so what an affiliate earns matches what the customer actually paid. You decide whether tax and discounts count toward the commission base.

== What the free version includes ==

= Affiliate registration and signup form =

Affiliates apply through a form you can place on any page.

* An affiliate dashboard page with the login and registration forms is created for you on activation
* `[ddwcaf_affiliate_registration_form_shortcode]` renders the affiliate registration form anywhere on your site
* `[ddwcaf_affiliate_dashboard_shortcode]` renders the affiliate dashboard on a page of your choice
* Rename either shortcode from Configuration > Shortcodes if you prefer your own tag
* Show the login form next to the signup form, or show the signup form on its own
* Add the affiliate signup fields to the standard WooCommerce registration page
* Choose which WordPress user roles are allowed to become affiliates
* Approve, reject, or ban applications from the affiliates list in your admin
* Add a new affiliate yourself from the admin using the Add New button on the affiliates screen

= Referral link tracking =

Every click on a referral link is matched to an affiliate through a browser cookie.

* Set the referral cookie lifetime in days
* Rename the referral URL parameter and the cookie name to suit your store
* Turn click logging on or off
* Every logged click stores the destination URL and the time it happened
* Affiliates build their own referral links from the link generator in their dashboard

= Commission calculation =

Commissions are recorded automatically from WooCommerce orders once an order reaches the status you configure.

* One global commission percentage applies to every affiliate
* Exclude tax from the commission base with the net of tax setting
* Exclude the discounted amount so coupons do not inflate what you pay
* Review every commission in the admin with the order reference, amount, affiliate, and status
* Filter the commission list by status, date, or affiliate

= Payout management =

* Bank transfer and PayPal are both available as payout methods, and you can switch either one off
* Affiliates save their own bank or PayPal details from their dashboard, so you do not have to collect them by email
* Create payout records from the admin and mark them paid once the money is sent
* Filter payouts by status so you can work through them in batches
* Each payout record keeps the affiliate, amount, method, and date

= Affiliate dashboard =

Affiliates see their own numbers without any access to your WordPress admin.

* Appears as an Affiliates tab in the WooCommerce My Account page, or on a standalone page through the shortcode
* Total earnings, paid earnings, unpaid earnings, and conversions at the top of the dashboard
* Commission list split by status so affiliates know what is pending and what has been paid
* Payout history with the current status of each request
* Visit log with the destination URL and timestamp of each recorded click
* Top products list showing which of your products earned them the most
* Referral link generator for any page or product
* Payout details form where they choose bank transfer or PayPal
* Optional WordPress sidebar widgets on the dashboard page

= Admin reporting =

* Affiliates list with a status control and an earnings summary for each affiliate
* Single affiliate screen with the full profile and that affiliate's commission history
* Dashboard with earnings, sales, visits, conversion rate and payouts, each compared with the previous period
* Commission log across all affiliates with filters and a count on each status tab
* Visit log across all affiliates showing referral source URLs
* Top products report showing which products drive the most affiliate revenue

= Dashboard styling =

* Set the brand primary colour used across the affiliate dashboard
* Control background, border, text, and value colours for the summary cards
* Set table header background and text colours
* Show or hide the summary card icons and change the icon size

= AI assistants (MCP) =

Ask Claude, ChatGPT, Cursor, VS Code or any MCP client about your affiliate program in plain words: "How did the affiliate program do last month?", "Who are my top affiliates?", "Who is waiting for approval?", "How much do I owe affiliates?"

* Tools for a program overview, affiliates and their applications, one affiliate in detail, referrals and commissions, payouts, payouts due, top affiliates, top products, referral visits and a settings summary
* Monthly affiliate program review and Review affiliate applications prompts
* Optional: let the assistant approve, reject or ban an affiliate and approve or cancel a commission, the same way as the admin lists, logged under WooCommerce > Status > Logs
* Store managers only. Payment details and visitor IP addresses are never shared
* Managed in DevDiggers Plugins > AI & MCP, with an on / off switch per plugin and per write tool (write tools start off) and an activity log
* Needs WordPress 6.9+ and the MCP Adapter (WooCommerce 10.3+ bundles it)
* Developers: the tools live in `includes/integrations/mcp-integration.php`; add, change or remove one with the `ddwcaf_mcp_abilities` filter

= Built for WooCommerce stores =

* Declared compatible with WooCommerce High Performance Order Storage (HPOS)
* Translation ready with a `.pot` file, so it works with WPML, Polylang, and Loco Translate
* Works with standard WooCommerce compatible themes
* Object oriented codebase with hooks and filters for custom development
* Admin screens adapt to smaller displays with a drawer based navigation

[Try the free demo](https://demo.devdiggers.com/woocommerce-affiliates-free/)

== What the Pro version adds ==

The free version covers a single global commission rate and manual payouts. Pro is for stores that need per product rates, automated payouts, and marketing material for affiliates.

= Commission rules =

* Commission rates per product, per category, or per user role
* Tiered rates that increase automatically as an affiliate reaches higher lifetime earnings
* A personal commission rate for an individual affiliate that overrides the global rate
* Exclude specific products or categories from earning commission
* A holding period so commissions only become payable after your refund window closes

= Coupon based referrals =

* Assign WooCommerce coupons to specific affiliates
* Affiliates earn commission when a customer checks out with their coupon, with no referral link needed
* Coupon assignment emails sent to the affiliate
* A coupons tab in the affiliate dashboard

= Automated payouts =

* Let affiliates request payouts themselves, or run payouts automatically on a chosen day each month
* Set a minimum balance before a payout can be requested or processed
* A step by step payout wizard for processing large batches
* Pay through bank transfer, PayPal, Stripe, or [WooCommerce Wallet](https://devdiggers.com/product/woocommerce-wallet-management/)

= Send the money without leaving WordPress =

Free payouts are a record keeping exercise: you send the money yourself and mark the record paid. Pro can move the money for you.

* PayPal Payouts sends the commission straight to the PayPal email address on the affiliate's profile, with nothing extra required from the affiliate
* Stripe Connect transfers to a Stripe Express account the affiliate connects once from their own dashboard, so Stripe collects their identity and bank details instead of you
* Sandbox and live environments for both gateways, with a connection test before you send anything real
* Payouts are sent through whichever gateway matches that affiliate's chosen withdrawal method
* A retry limit per payout, a per payout audit log, and an email alert to you when a transfer fails
* Keep automatic sending switched off and both gateways still work for one off manual sends
* Stripe keys can live in a `wp-config.php` constant instead of the database

= Lifetime commissions =

* Bind a referred customer to the affiliate who first won them, so their later orders keep earning
* The binding is written once and never overwritten, so the affiliate who did the work keeps the customer
* Set a lifetime window in days, or leave it unlimited
* Pay commission on WooCommerce Subscriptions renewals, not only the first order

= Public affiliate leaderboard =

* `[ddwcaf_affiliate_leaderboard_shortcode]` ranks your top affiliates on any page
* Card, compact list, or podium layout with rank badges and medal colours
* Choose how many affiliates are listed and whether the top three are highlighted
* Show or hide earned amounts, referred order counts, and Gravatar avatars
* Anonymise affiliate names if you would rather not publish who is who
* The leaderboard stylesheet only loads on pages that contain the shortcode

= Marketing tools for affiliates =

* Upload banners and text links as creatives that affiliates copy from their dashboard
* One click sharing to 10+ networks including Facebook, WhatsApp, LinkedIn, X, and email
* Pinterest ready image uploads
* Default share titles and messages so your branding stays consistent

= Custom registration fields =

* Add your own fields to the affiliate signup form using text, select, radio, checkbox, and textarea inputs
* Choose which profile fields affiliates are allowed to edit
* Require affiliates to accept your program terms during signup

= Fraud controls =

* Refuse or flag a commission when the buyer's email, IP address, browser or billing details match the affiliate
* Hold doubtful commissions as Flagged for Review, never paid until you approve them
* New customers only, no commission on free orders, and a minimum order total
* Block emails, email domains and IP addresses from earning commission
* A Fraud report listing the affiliates and orders the checks caught
* Set a debounce time so repeated clicks from the same visitor are not counted as separate visits
* Decide whether a newer referral link overwrites an existing affiliate cookie
* Clear the referral cookie after a purchase
* CAPTCHA on the signup form through the [WooCommerce Advanced CAPTCHA](https://devdiggers.com/product/woocommerce-advanced-captcha/) plugin by DevDiggers, sold separately

= Email notifications =

* Automated emails for registration, approval, and commission updates

= Advanced reports =

* Referral sales, commission, orders, visits and conversion rate for any date range, compared with the previous period or the same period last year
* Top affiliates, top products, traffic sources and landing pages, each with CSV export
* Commission by status, paid out by payout method, and a busiest times heatmap for referral visits
* Filter every report by affiliate

= Dashboard endpoints =

* Custom URL endpoints and titles for each affiliate dashboard section
* Custom endpoint slug and title for the My Account affiliate tab

[Try the Pro demo](https://demo.devdiggers.com/woocommerce-affiliates/) or [see the full comparison](https://devdiggers.com/product/woocommerce-affiliates/#free-vs-pro)

= A note from the founder =

Hi, I am Yash Kapoor, founder of DevDiggers. Hosted affiliate networks charge a monthly fee and then take a cut of sales you already paid an affiliate to make. I built this plugin so your program runs on your own orders and your own data. My team keeps it updated for every new WooCommerce release, and the developers who wrote it answer the support forum.

Have a question? Ask in the support forum or message me directly on [LinkedIn](https://www.linkedin.com/in/iamyashkapoor/).

== Installation ==

**From your WordPress admin**

1. Go to Plugins > Add New.
2. Search for Affiliates for WooCommerce by DevDiggers.
3. Click Install Now, then Activate.

**Manual upload**

1. Download the zip from WordPress.org.
2. Go to Plugins > Add New > Upload Plugin.
3. Upload the zip, click Install Now, then Activate.

You can also unzip the file and upload the folder to `/wp-content/plugins/` over FTP, then activate it from the Plugins screen.

**First run**

1. Open DevDiggers Plugins > Affiliates > Configuration > General and turn on the affiliate system.
2. Set your commission percentage under Configuration > Commissions.
3. Set the referral cookie lifetime under Configuration > Referrals.
4. Share the affiliate dashboard page URL and start approving signups.

WooCommerce must be installed and active.

== Frequently Asked Questions ==

= How does affiliate referral tracking work? =

A referral link carries the affiliate's ID in a URL parameter. When a visitor opens it, the plugin stores a cookie in their browser. If that visitor places an order before the cookie expires, the commission is recorded against that affiliate. You set the cookie lifetime in days under Configuration > Referrals.

= How many affiliates can I have? =

There is no limit in the free version. The admin lists are filterable, so you can still find a specific affiliate once the program grows.

= How do I pay my affiliates? =

The free version uses manual payouts. Affiliates save their bank transfer or PayPal details in their dashboard, you create a payout record from the admin, send the money through your own bank or PayPal account, and mark the record as paid. The plugin does not move money on its own. Pro adds affiliate requested payouts, scheduled monthly payouts, minimum payout thresholds, WooCommerce Wallet, and automatic sending through the PayPal Payouts API or Stripe Connect.

= Can I set a different commission rate per product or per affiliate? =

Not in the free version, which uses one global percentage for everyone. Per product, per category, per user role, per affiliate, and tiered rates are Pro features.

= Can affiliates earn commission from coupon codes instead of links? =

Coupon based referral tracking is a Pro feature. In the free version, commission is tracked through referral links and the referral cookie.

= Can I stop affiliates from earning commission on their own orders? =

Self referral blocking is a Pro feature. The free version records the commission whenever the referral cookie is present at checkout.

= Can an affiliate keep earning on a customer's future orders? =

Lifetime commissions are a Pro feature. Pro links a referred customer to the affiliate who first won them, so orders placed after the referral cookie has expired still earn, for an unlimited period or a window of days you set. Pro can also pay commission on WooCommerce Subscriptions renewals. The free version pays on orders placed while the referral cookie is still alive.

= Can I show a public leaderboard of my top affiliates? =

The affiliate leaderboard shortcode is a Pro feature. It ranks your top affiliates on any page in a card, list, or podium layout, and you decide whether earnings, order counts, and avatars are visible, or whether names are anonymised.

= Does this work with WooCommerce HPOS? =

Yes. The plugin declares compatibility with WooCommerce High Performance Order Storage and has been tested with HPOS turned on.

= Do affiliates need access to my WordPress admin? =

No. The affiliate dashboard sits inside the WooCommerce My Account page, or on any page where you place the dashboard shortcode. Affiliates see only their own earnings, commissions, payouts, visits, top products, and link generator.

= Which shortcodes are included? =

`[ddwcaf_affiliate_registration_form_shortcode]` outputs the affiliate registration form, with the login form next to it if you want. `[ddwcaf_affiliate_dashboard_shortcode]` outputs the affiliate dashboard. Both tags can be renamed under Configuration > Shortcodes.

= Do commissions include tax and discounts? =

That is your choice. Configuration > Commissions has a net of tax setting and a setting that excludes the discounted amount, so a coupon does not increase what you owe the affiliate.

= Can I control who is allowed to become an affiliate? =

Yes. Under Configuration > General you pick which WordPress user roles can register as affiliates, and every application still needs your approval before it becomes active.

= Can I change the look of the affiliate dashboard? =

Yes. Configuration > Layout sets the brand colour, card background, border, text, value, and table header colours, plus the icon size on the summary cards.

= Do I need to write any code? =

No. Everything is set through labelled admin fields, and the pages are built with shortcodes. Developers who want to go further will find hooks and filters through the codebase.

= Where do I get support? =

Post in the support forum here on WordPress.org for the free version. The full documentation is at [docs.devdiggers.com/woocommerce-affiliates](https://docs.devdiggers.com/woocommerce-affiliates/). Pro licence holders get direct support from DevDiggers.

== External services ==

This plugin connects to two services run by DevDiggers. Both are used in the WordPress admin only and neither is involved in referral tracking, commissions, or payouts.

**DevDiggers plugin catalogue**

The DevDiggers admin screen loads the list of DevDiggers plugins so it can show which of them you already have installed. The request is sent to `https://devdiggers.com/wp-json/ddwcs/v1/plugins` when that screen is opened. It sends no personal data and no store data, only a standard user agent identifying the plugin framework version.

**DevDiggers newsletter signup**

If you type an email address into the newsletter box on the DevDiggers admin screen and submit it, that email address, a "newsletter" tag, and your site URL are sent to `https://devdiggers.com/`. This only happens when you submit the form yourself.

Terms of service: [https://devdiggers.com/terms-and-conditions/](https://devdiggers.com/terms-and-conditions/)
Privacy policy: [https://devdiggers.com/privacy-policy/](https://devdiggers.com/privacy-policy/)

== Source code and build tools ==

The JavaScript and CSS shipped in `assets/` are compiled with webpack and Babel from the sources in `src/`, which is excluded from the distributed zip to keep it small. The full source, including `src/`, `webpack.config.js`, `babel.config.js`, and `package.json`, is available from the plugin page at [devdiggers.com](https://devdiggers.com/product/woocommerce-affiliates/).

To build from source:

1. `npm install`
2. `npm run build`

== Screenshots ==

1. Admin dashboard with total earnings, paid and unpaid earnings, quick stats, and charts
2. Affiliate dashboard with total earnings, paid earnings, unpaid earnings, and quick stats
3. Affiliate commission list with amounts, order references, dates, and statuses
4. Affiliate payout history with the current status of each request
5. Affiliate visit log with referral source URLs and timestamps
6. Affiliate top products list showing which products earned the most commission
7. Referral link generator where affiliates build links for any page or product
8. Affiliate registration and login page built with the registration shortcode
9. Admin affiliates list with status controls and an earnings summary per affiliate
10. Single affiliate screen with the full profile and commission history
11. Admin commission list with filters for status, date, and affiliate
12. Admin payout list with manual payout creation and status controls
13. Admin top products report across all affiliates
14. Admin visit log with the affiliate, URL, and timestamp of every referral click
15. Registration fields configuration screen

== Changelog ==

= 2.5.1 =
* Fixed: With a DevDiggers Pro plugin active, the site could stop with "Class DevDiggers_Notifications not found" or "Call to undefined function ddfw_register_plugin_for_updates()" when this plugin carried a newer DevDiggers framework than the Pro plugin. The Pro plugin's framework now always runs when one is active (DevDiggers framework 1.3.2).

= 2.5.0 =
* Added AI assistants (MCP): ask Claude, ChatGPT, Cursor, VS Code or any MCP client about your affiliate program, affiliates and applications, referrals and commissions, payouts and payouts due, top affiliates and products, and referral visits. Optional tools let the assistant approve, reject or ban an affiliate and approve or cancel a commission; they stay off until you allow them.
* Added the DevDiggers Plugins > AI & MCP page: connect Claude, ChatGPT, Claude Code, Codex, Cursor, VS Code or any MCP client by signing in and clicking Allow in WordPress, with nothing to copy. Switch each plugin and each write tool on or off, test tools in the Try panel and review every call in the activity log.
* Added a Search button in the plugin header (or press Ctrl/Cmd + K) that finds affiliates, commissions, payouts and settings from any plugin screen.
* Updated the bundled DevDiggers framework to 1.3.1. The title bar with the Save button now stays visible on desktop while you scroll an edit screen, and admin charts and pickers no longer break when another theme or plugin replaces the shared select2 script.
* Security: creating payouts now checks the user's permission and validates the affiliate IDs.
* Security: the Top Products report only accepts known columns as its sort order.
* Security: bank details an affiliate saves are stored as plain text and escaped wherever they are shown, including the admin Payouts list.
* Security: the affiliate dashboard's paged commissions table only returns the signed in affiliate's own commissions.
* Security: the affiliate settings form only works for affiliates, and the Become an Affiliate form only for users in an allowed role who are not affiliates yet.
* Security: payout runs for one affiliate can no longer overlap, so a double click cannot create two payouts for the same commissions.
* Fixed the "Undefined variable $permalink" PHP warning when no affiliate dashboard page is set, and the My Account dashboard option now works without picking a page.
* Fixed a fatal error when a link with apply-promocode was opened outside the shop, such as on a REST or cron request.
* Fixed affiliates earning commission on their own orders placed as a guest with their account email.
* Fixed the payout status dropdown on the Manage Payout screen, which showed no options.

= 2.4.0 =
* Improved the Dashboard so its figures match the Pro Reports page. Refunded commission no longer counts as earnings, and each card now shows the previous period's figure.
* Improved the Dashboard conversion rate and average commission cards, which now compare with the previous period too.
* Improved Dashboard speed. It runs a few queries instead of fifty and keeps its figures until a commission, payout or visit changes.
* Fixed the store revenue line on the Dashboard chart dipping below zero on days with a refund.
* Added counts to the status tabs on the Commissions, Payouts and Visits lists.
* Added a clear empty state to every admin list, with its own message when a search or filter matches nothing.
* Added database indexes on visit, commission and payout dates and affiliates, so lists and the Dashboard stay fast on large stores. They are added automatically on update.
* Improved money formatting on the affiliate charts in admin, which now follow the store's currency position and separators.
* Updated the status badge colours to match the other DevDiggers plugins.
* Fixed the Commissions, Visits and Payouts date filters leaving out the last day of the range.
* Fixed the Automatic Withdrawal payout reference showing as a raw key in the Payouts list.
* Fixed JavaScript errors on the Affiliates admin screens that stopped WordPress audio and video players from loading.
* Fixed typos in list headings and empty list messages.
* Added Pro previews of the Fraud report and the Fraud Prevention settings, and refreshed the Reports preview to show the new Pro Reports page.
* Moved the fraud prevention Pro preview from the Referrals tab to its own Fraud Prevention tab.
* Updated the bundled DevDiggers framework to 1.2.0.
* Tested with WordPress 7.1 and WooCommerce 11.2.

= 2.3.0 =
* Upgraded to DevDiggers Framework 1.1.0: admin screens now open instantly without a full page reload, with skeleton placeholders while a screen loads.
* Improved list screens: the title action buttons, search box, bulk actions and pagination now follow one consistent layout.
* Fixed minor PHP warnings and JavaScript errors seen after in-place navigation.
* Bug fixes and stability improvements.

= 2.2.0 =
* Added Pro previews across the configuration screens so you can see what the Pro version does before deciding: lifetime commissions, subscription renewal commissions, referral fraud prevention, the affiliate leaderboard, automatic payouts, PayPal Payouts and Stripe Connect.
* Added Stripe Connect to the withdrawal methods list, and noted on the PayPal row that automatic payouts are a Pro feature.
* Moved the affiliate leaderboard settings to the General tab. The Shortcodes tab now only holds the leaderboard shortcode itself, alongside the other shortcodes.
* Made the default "How will you promote our site?" options translatable, along with the confirmation shown when removing a row in the admin.
* Tested with WordPress 7.1 and WooCommerce 11.0.1.

= 2.1.3 =
* Fixed a fatal error that could occur when another DevDiggers plugin was active at the same time. Both plugins can now load together without conflict.
* Fixed the Documentation link on the Plugins screen, which pointed at a page that no longer existed.
* Tested with WordPress 7.1 and WooCommerce 11.0.1.
* Rewrote the plugin documentation so the free and Pro feature lists match what each version actually does.

= 2.1.2 =
* Fixed a fatal error on the plugin dashboard.

= 2.1.1 =
* Updated the framework for better speed and stability.

= 2.1.0 =
* Added a setup wizard for first time configuration.
* Updated the framework for better speed and stability.
* General performance improvements and code cleanup.

= 2.0.4 =
* Fixed the licence issue introduced in the previous release.

= 2.0.3 =
* Fixed a compatibility issue with some themes.

= 2.0.2 =
* Fixed a conflict with other DevDiggers plugins.

= 2.0.1 =
* Fixed a compatibility issue with Affiliates for WooCommerce Pro below v2.0.0.
* Added compatibility with the latest WordPress and WooCommerce releases.

= 2.0.0 =
* Added DevDiggers Framework integration for a single admin experience across DevDiggers plugins.
* Redesigned the affiliate dashboard with a responsive layout.
* Rebuilt the admin dashboard for smaller screens.
* Added drawer based mobile navigation for admin settings.
* Refactored the backend to an object oriented structure.
* Added a new SVG icon set for the affiliate dashboard.

= 1.1.1 =
* Added compatibility with the latest WordPress and WooCommerce releases.
* Fixed security issues.

= 1.1.0 =
* Added WooCommerce HPOS compatibility.
* Added compatibility with the latest WordPress and WooCommerce releases.
* Fixed security issues.

= 1.0.1 =
* Added compatibility with the latest WordPress and WooCommerce releases.
* Fixed security issues.

= 1.0 =
* Initial release.

== Upgrade Notice ==

= 2.5.1 =
Fixes a fatal error on sites that also run a DevDiggers Pro plugin. Recommended update.

= 2.5.0 =
Adds AI assistant (MCP) support with the new DevDiggers AI & MCP page, and security fixes for payouts, affiliate bank details, the commissions table and the Top Products report. Strongly recommended for all users.

= 2.4.0 =
Faster Dashboard with figures that match the Pro Reports page, counts on the list status tabs, and date filter fixes. Recommended for all users.

= 2.3.0 =
Adds faster admin navigation without page reloads, a refreshed list-screen layout and minor bug fixes. Recommended for all users.

= 2.2.0 =
Adds Pro previews for lifetime commissions, the affiliate leaderboard, and automatic PayPal and Stripe payouts. Moves the leaderboard settings to the General tab and makes several remaining strings translatable.

= 2.1.3 =
Fixes a fatal error when another DevDiggers plugin is active alongside this one. Adds WordPress 7.1 and WooCommerce 11.0.1 compatibility. Recommended for all users.
