<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v13 rules ===

# Laravel 13

- Use `search-docs` for version-specific Laravel documentation and code examples before changes that depend on Laravel APIs or behavior.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

=== nativephp/mobile/core rules ===

## NativePHP Mobile

- NativePHP Mobile builds **fully native** iOS and Android apps with Laravel. Screens render as SwiftUI and Jetpack
  Compose, driven by PHP running on the device with SQLite. There is no web server.
- IMPORTANT: activate the `nativephp-mobile` skill whenever you work on a NativePHP app, and the `nativephp-mobile-ui`
  skill whenever you write or change a screen's Blade view.
- Docs: if the `nativephp-docs` MCP tools are available, use them (`get_edge_component`, `search_docs`, `get_page`).
  Otherwise fetch the page as markdown by adding `.md` to its URL:
  `https://nativephp.com/docs/mobile/4/edge-components/list.md`. Read an element's page before using a prop you
  haven't seen work: unknown attributes are dropped without an error.

### Native UI first

- A screen is a `NativeComponent` class in `app/NativeComponents`, a Blade view in `resources/views/native/` and a
  `Route::native()` line in `routes/mobile.php`. `php artisan native:make Name` creates the class and the view.
- Build every screen from EDGE elements (`<native:column>`, `<native:text>`, `<native:button>`, …). Never build new
  screens as web views, Livewire or Inertia pages. If the user asks for one, build it natively and explain why; only
  use `<native:webview>` if they insist. Suggest converting existing web-view screens (`nativephp-webview-to-native`
  skill).
- Every element is drawn by the `nativephp/mobile-ui` plugin, even `column` and `text`. It must be registered (see
  plugins below): otherwise its elements (`button`, `list-item`, the inputs) throw "Unknown native element type", and
  `column`, `row` and `text` silently draw plain or blank.
- Text fields are `outlined-text-input`, `filled-text-input` and `bare-text-input`. There is no `text-input`.
- Style with Tailwind classes in `class` / `:class` only. There is no `style` attribute.
- Use theme tokens (`bg-theme-surface`, `text-theme-on-surface`, `bg-theme-primary/15`) from `config/native-ui.php`,
  not hex colours, and font aliases from its `fonts` block (`font="headline"`), not font file names.
- Use the chrome elements for bars (`<native:top-bar>`, `<native:bottom-nav>`, `<native:fab>`,
  `<native:bottom-bar>`). Never draw a top bar or tab bar out of rows. Screens with a top bar or tab bar
  get safe areas handled; other screens use `safe-area` classes.
- Use `<native:icon>` for icons, never emoji in UI text unless the user asks for emoji.
- One screen per route; move between them with `$this->navigate()` / `$this->back()`. Extract repeated rows and cards
  into child components (any `NativeComponent` mounts as `<native:kebab-name>`), key them with a stable id, and mark
  list rows `#[Memo]`. Use `<native:list>` for long lists and `$this->async()` for slow work.

### Check your work

- Test screens with Pest and `Native\Mobile\Testing\Native::test()`. It needs no device and runs in seconds.
- When a change needs a device, build it yourself against a booted simulator or running emulator:
  `php artisan native:run ios <UDID> --no-tty -n` (or `android <SERIAL>`). It returns once the app is launched.
  `xcrun simctl list devices booted` and `adb devices` list them. If none is running, say so and give the command.
- Leave `--watch`, `native:watch` (they never exit), release builds, signing, `native:package` and store uploads to
  the user unless they ask.

### Plugins

- Native features beyond Device, Dialog, File and System (camera, biometrics, push, …) are plugins. Check the
  marketplace (`https://nativephp.com/plugins`, or the `search_plugins` MCP tool) before building one with
  `php artisan native:plugin:create`. A missing native feature is never a reason to fall back to a web view.
- Installing a plugin takes four steps, then a rebuild:
  1. `composer require vendor/plugin-name`
  2. `php artisan vendor:publish --tag=nativephp-plugins-provider` (once per app)
  3. `php artisan native:plugin:register vendor/plugin-name`
  4. `php artisan native:plugin:list` to check it shows as registered

### Data

- SQLite is the only database. Migrations run on every app start, and there is no `db:seed` on device: seed from a
  migration's `up()` (call a Seeder class from there if it helps). Seed migrations must be safe on fresh installs and
  on upgrades of existing user data.

### Security

- Web-view script can reach PHP, so treat anything a web view can reach as untrusted input.
- Never `unserialize()` bytes the app didn't create and authenticate. Sign or encrypt serialized values with the app
  key (`app('encrypter')->getKey()`) when you write them, verify or decrypt before you unserialize, and drop anything
  that doesn't match. Prefer `json_encode` / `json_decode` when you don't need PHP objects.

=== nativephp/mobile-browser/core rules ===

## nativephp/browser

Open URLs in system browser, in-app browser, and OAuth authentication sessions.

### PHP Usage (Livewire/Blade)

Use the `Browser` facade:

<code-snippet name="Using Browser Facade" lang="php">
use Native\Mobile\Facades\Browser;

// Open in in-app browser (keeps users in your app)
Browser::inApp('https://nativephp.com/mobile');

// Open in system browser (leaves your app)
Browser::open('https://nativephp.com/mobile');

// OAuth authentication with automatic redirect handling
Browser::auth('https://provider.com/oauth/authorize?client_id=123&redirect_uri=nativephp://127.0.0.1/auth/callback');
</code-snippet>

### JavaScript Usage (Vue/React/Inertia)

<code-snippet name="Using Browser in JavaScript" lang="javascript">
import { browser } from '#nativephp';

// Open in in-app browser
await browser.inApp('https://nativephp.com/mobile');

// Open in system browser
await browser.open('https://nativephp.com/mobile');

// OAuth authentication
await browser.auth('https://provider.com/oauth/authorize?client_id=123&redirect_uri=nativephp://127.0.0.1/auth/callback');
</code-snippet>

### Methods

- `Browser::inApp(string $url)` - Opens in embedded browser (SFSafariViewController/Chrome Custom Tabs)
- `Browser::open(string $url)` - Opens in device's default browser
- `Browser::auth(string $url)` - Opens OAuth authentication browser with automatic redirect handling

### When to Use Each Method

- **`inApp()`**: Keep users within your app for documentation, help pages, or related content
- **`open()`**: Use when full browser features are required for complex web applications
- **`auth()`**: Implement OAuth authentication flows with secure, automatic redirect handling

=== nativephp/mobile-ui/core rules ===

## nativephp/mobile-ui

Draws every `<native:*>` element: SwiftUI on iOS, Jetpack Compose on Android. Activate the `nativephp-mobile-ui`
skill before writing or changing a screen's Blade view; it has the element catalog, each element's traps, theming,
fonts and accessibility. For one element's full props, use the docs MCP tool `get_edge_component` (or fetch
`https://nativephp.com/docs/mobile/4/edge-components/<element>.md`).

### Rules

- The plugin must be registered (`php artisan native:plugin:register nativephp/mobile-ui`). Otherwise its elements
  (`button`, `list-item`, the inputs) throw "Unknown native element type", and `column`, `row` and `text` silently
  draw plain or blank.
- Only registered element tags exist. There is no `text-input`: use `outlined-text-input`, `filled-text-input` or
  `bare-text-input`. An unknown attribute, event or Tailwind class is dropped without an error, so check the element's
  docs instead of guessing. With `APP_DEBUG=true`, dropped Tailwind classes are logged as "NativePHP EDGE dropped
  unsupported Tailwind classes".
- Style with Tailwind classes in `class`, never `style=""`. Colours come from theme tokens (`bg-theme-primary`,
  `text-theme-on-surface`, `border-theme-outline`), which switch for dark mode by themselves; add a missing role to
  the theme rather than pasting hex. Controls (buttons, inputs, toggles) are drawn from the theme and ignore
  per-instance colours: pick a button `variant`, and restyle inputs and toggles through theme tokens.
- Bind text inputs with `native:model.debounce.300ms` or `.blur`, and also take the text `@submit` passes as the
  handler's last argument. Plain live binding can drop characters under fast typing.
- Use `<native:icon>` with names that map on both platforms, or `:ios` / `:android` enums from
  `php artisan native-ui:generate-icons`. Never emoji as icons.
- Set `a11y-label` on icon-only buttons, chips and tabs.
- Image `src` is a URL, a device file path, or a path relative to `public/` (`img/logo.png`, no leading slash).
- Long or changing collections go in `<native:list>`, `<native:lazy-stack>`, `<native:virtual-list>` or
  `<native:lazy-grid>`, with `native:key` on every row, not a `scroll-view` of hundreds of children.
- Fonts live in `resources/fonts/` (`php artisan native:font <Family>`) and appear only after a rebuild.

</laravel-boost-guidelines>
