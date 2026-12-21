# Changelog

## TODO

### Bugs
- [x] `ValidateGlobalConfig::validateStorageConfig()` — `host` validation only checks IP (`FILTER_VALIDATE_IP`), should also accept hostnames (e.g. Docker container names)
- [x] `Postgre::dbConnect()` / `AbstractDb::dbTransactions()` / `AbstractDb::dbCursor()` — `is_object($this->handle)` crashes on uninitialized typed property when PDO connection fails — changed to `isset($this->handle)`
- [x] `CliTable::writeTableHorizontal()` — missing 1-char left padding in cells — added space prefix in `printf` format string
- [x] `StorageException` / `ControllerException` — when `'details' => null`, displays literal `$value$` instead of nothing
- [x] `AbstractDb::validateTransactionParams()` — `params` was required in validation rules for `prepare` scenario, making auto-extract from SQL unreachable. Removed `params` from required keys; now auto-extracted via `preg_match_all('/(:\w+)/')` when not provided, consistent with `validateExecuteParams()` behavior.
- [x] `AbstractDb::validateExecuteParams()` / `validateTransactionParams()` — `array_unique()` on auto-extracted params preserved original non-sequential keys from `preg_match_all`, causing `pdoTypes[$index]` lookup to fail when SQL reuses the same placeholder. Added `array_values()` after `array_unique()` to reset keys to sequential `0..N-1`.

### Plans
- [x] Setup CLI — `php index.php setup` ([docs/PLAN_SetupCli.md](PLAN_SetupCli.md))
- [x] LDAP Authentication (Samba DC) — ([docs/PLAN_LdapAuth.md](PLAN_LdapAuth.md))
- [x] CSP Nonce — ([docs/PLAN_CspNonce.md](PLAN_CspNonce.md))
- [x] InjectHtml — ([docs/PLAN_InjectHtml.md](PLAN_InjectHtml.md))
- [x] OpusSelect — ([docs/PLAN_OpusSelect.md](PLAN_OpusSelect.md))
- [x] StandardFormElements — ([docs/PLAN_StandardFormElements.md](PLAN_StandardFormElements.md))

### Config class
- [x] `Config::setTemporaryDbConfig()` — add a temporary runtime storage config entry (e.g. `_setup_temp` for `setup sql create`)
- [x] `Config::removeTemporaryDbConfig()` — remove a temporary runtime storage config entry (cleanup after execution)

### Sidebar
- [x] `ValidateSidebarItems::validateItems()` / `validateItem()` — string `'hr'` in items array causes type error — added `continue` to skip divider strings in both top-level and dropdown validation loops
- [x] `Sidebar` access control — optional `access` key on sidebar items (integer level). `ValidateSidebarItems` defaults to `0` (visible to all) for backward compatibility. `Sidebar::addSidebar()` filters items via `Authorization::accessSidebar()`. Dropdown children filtered individually; parent hidden when no children remain. New `Authorization::accessSidebar(int): bool` method. `TraitHTML::EXCLUDED_KEYS` updated to exclude `access` from HTML attributes.

### CSS / JS
- [x] `dashboard-opus` — responsive width: `25%` on screens ≤ 1920px (`@media max-width: 1920px`), default `20%` on larger screens
- [x] `dashboard-opus-hidden` — responsive hide: dashboard hidden on small screens (`< 1400px`) only when async page is active
- [x] `OpusAsyncPage` — toggle `dashboard-opus-hidden` class on `load()` / `close()`
- [x] `OpusAsyncPage.alert()` — static method for dismissible Bootstrap alerts inside async pages. Accepts plain string or `ControllerException` response object `{message, details}`. Auto-selects icon and shadow by type (`success`/`danger`/`warning`). Auto-dismiss with fade. Requires `.async-page-alerts` container in async page body.
- [x] `OpusAsyncPage.submitStart()` / `submitEnd()` — static methods for spinner animation on submit/save buttons inside async pages. `submitStart(btn)` disables button and adds `spinner-border` classes to `<span>`. `submitEnd(btn)` removes spinner and re-enables button.
- [x] `OpusSelect.setValues()` — static method to programmatically set selected values on a bound OpusSelect. Accepts single value or array. Updates native `<option>` states and triggers `#syncState` via `change` event. Works for single, multi, and visible modes (static and AJAX).
- [x] `carousel-control-prev-icon` / `carousel-control-next-icon` — custom icon colors (success) for light and dark theme, `filter: none` override for dark mode
- [x] `btn-check` toggle icon swap — `.btn-check:checked + .btn > .bi-square::before` overrides glyph to `bi-check-square` (`\f27a`) via CSS only, no JS needed
- [ ] Chart library (chart.js + optional API for data fetching)
- [ ] Copy to clipboard — click icon to copy text (e.g. table cell, code block)

- [x] `OpusModal.bindAjaxModal()` — added optional `signal` parameter (`AbortSignal`). When provided, passed to both `show.bs.modal` and `hide.bs.modal` `addEventListener` calls. Aborting the controller removes all listeners, preventing accumulation on persistent modal DOM elements across async page reloads.
- [x] `OpusDataTable` — delegated `change` handlers on `document` (from `reloadTable()` / `reloadBody()`) now use jQuery namespace `.opus_dt_{app}_{event}`. `destroyTable()` calls `jQuery(document).off("change" + this.ns)` to remove them, preventing stale handlers from referencing destroyed `this.dt` instances.
- [x] `OpusSelect` — `#selectAjaxOption` (single mode) no longer clears `select.innerHTML`. Instead removes only non-ftext options, preserving the `<option data-ftext>` placeholder. Fixes trigger text disappearing after clearing an AJAX-based single select.
- [x] `OpusSelect.setValues()` — now calls `#updateTrigger` after updating option states, so trigger text reflects the new selection (or ftext placeholder when cleared). Previously only dispatched `change` event without visual update.
- [x] `StandardFormElements::resolveAjaxDefault()` / `selectValue()` — all `['empty' => true]` returns now include `'all' => false`, preventing spurious `<option value="All">All</option>` rendering when the `all` key was missing.
- [x] `StandardFormElements::selectValue()` — AJAX selects with `ftext` in template now render ftext as a regular `<option value="">` (first option) instead of `<option data-ftext>`. JS loads AJAX options after it. `ftext` on `$element['option']` set to `null` to prevent duplicate.
- [x] `OpusSelect` — AJAX single-mode `#open` renders static ftext item (`.opus-select-option--static`) at top of popup from native `<option value="">`. Clicking it resets select. `#fetch` preserves static items when clearing. `#selectAjaxOption` preserves `<option value="">` in native select. `#updateTrigger` recognizes both `data-ftext` and `value=""` as placeholder.

### Lang
- [x] `Lang::get()` — added variadic `string ...$args` parameter. When provided, the resolved translation is passed through `sprintf($translation, ...$args)`. Fully backward-compatible — without arguments behaves identically to before.

### Buttons
- [x] `Buttons::confirmButton()` — new Bootstrap `btn-check` toggle button (checkbox + label). Returns raw HTML string (not array) because `Form::addElement()` cannot render `<input>` + `<label>` pair. Options: `text` (lang key), `icon` (bi class), `variant` (outline color), `style` (inline CSS), `disabled`

### StandardForm
- [x] `dataSourceArray()` — `attribute => 'select'` now merges `$data[]['template']` (base) with `$this->template` (override), preserving `text`/`value` from data unless explicitly overridden. Other attributes (`default`, `select-opus`, `readonly`) fully replace `$data[]['template']` as before.

### StandardFormElements
- [x] `glow` option — new `$options->glow` (bool, default `false`). Adds `placeholder-glow` class to `input-group` wrapper in `createElement()` (floating mode only). JS can then toggle `placeholder` class on children for skeleton loading effect.
- [x] `selectValue()` AJAX pre-selected defaults — Scenario 2 (OpusSelect AJAX) now renders `<option value="X" selected>Text</option>` when `$data['value']` is set. New `resolveAjaxDefault()` reads `asyncSelect` config, resolves text via `fetchByValues()` (SQL prepared statements) or static array lookup. Supports flat and optgroup scenarios, single and multi. JS `#createAjaxOptionItem` detects pre-existing `<option>` and marks them visually.

### Docs
- [x] `CONFIGURATION_LDAP.md` — translated from Polish to English (all other CONFIGURATION docs were already in English)

## Completed (v1.0)

- [x] Adjust directory/namespace to current changes
- [x] Required _public_ directory structure
- [x] CSS
	- [x] _opus.css_ file copied to _public/vendor/opus_
	- [x] Design a light/dark view
	- [x] App-level CSS file support
- [x] Config class
	- [x] Adapting the class to the new version of the configuration file
	- [x] `"role": "prod|dev"` default is prod
	- [x] `"vendor:" ...` file path validation
- [x] Opus\view\login\Login class
	- [x] Rewriting Login class using StandardFormElements
- [x] Lang class
	- [x] Handle messages depending on the selected language
- [x] Query class
	- [x] SELECT
- [x] Subpages loaded asynchronously
	- [x] AsyncPage class
	- [x] Asynchronous functions for loading subpage content in _global.js_
	- [x] Renamed _sApp_ to _asyncPage_ in config
	- [x] Event class handles asyncpage loading
	- [x] asyncAction(): mixed in InterfaceController
	- [x] Request class, TYPE_ASYNC_PAGE = 'apage'
- [x] New internal app: _demo_
	- [x] Sidebar, Modal, Offcanvas, Collapse, Buttons
	- [x] SQL for table event
	- [x] Table with asyncTable event
	- [x] OpusSelect — replacing Select2
	- [x] OpusDatePicker — replacing TempusDominus
- [x] JS
	- [x] Generating _opus.js_ from _Opus/js_ files
	- [x] _opus.js_ copied to _public/vendor/opus_
	- [x] _{{app_name}}.lib.js_ compiled and copied
	- [x] JS files from config added at end of `<body>`
	- [x] Adjust scanFiles function
	- [x] OpusSelect (ajax, search, selectEvent)
	- [x] OpusDatePicker
	- [x] Light/dark view toggle from navbar
- [x] Layout class — offcanvas html (not applicable — navbar offcanvas has different structure)
- [x] View class — finished while writing the _Demo_ application
- [x] Internal apps
	- [x] Settings - user panel settings with the ability to change for root
	- [x] Logs - search engine for all saved events
	- [x] Profile - a place where the user can change their data and reset their password
- [x] Known issues
	- [x] Navbar incorrectly displays icons in resolutions other than the default browser resolution
	- [x] Offcanvas-header - after changing the theme to dark, the text color remains black
	- [x] Opening the second page in the browser changes csrf token, which causes an error in the first page opened
	- [x] CSP blocks inline style attributes (`style-src 'self'`) — added `'unsafe-inline'` to `style-src`
	- [x] CSP blocks Bootstrap's inline SVG data URIs in CSS variables (`img-src 'self'`) — added `data:` to `img-src`
	- [x] `AbstractController::setServerTimezone()` — `/etc/timezone` missing on Debian 13 (Trixie) — added `readlink('/etc/localtime')` fallback
	- [x] `CliArguments::langFile()` — CLI help read from `{lang}_{app}.json` incompatible with `Lang` class — renamed to `errorFile()`, reads from optional `{lang}_error.json` per app, falls back to central `{lang}_error.json`
