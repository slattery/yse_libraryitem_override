# YSE LibraryItem Override

## Introduction

Paragraphs Library shows a stored paragraph on many pages, always with the
behavior settings stored in the library. With this module, a library item is
shown with the behavior settings chosen on the page instead, such as a style or
a view mode. The library item itself is not changed.

## Requirements

- Drupal 11.5 or later
- PHP 8.3 or later
- [Paragraphs](https://www.drupal.org/project/paragraphs) 1.23 or later, with
  its Paragraphs Library module
- [Entity Usage](https://www.drupal.org/project/entity_usage), which Paragraphs
  Library needs

It is useful together with modules that add paragraph behaviors, such as
[Style Options](https://www.drupal.org/project/style_options) or
[Paragraphs View Modes](https://www.drupal.org/project/paragraphs_viewmode), but
does not need them. Sites on Drupal 10 should stay on version 1.3.

Paragraphs View Modes 8.x-1.2 needs a patch to work on Drupal 11: without one,
any paragraph that uses its behavior stops the page with an error, with or
without this module.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/yse_libraryitem_override:^3.0
drush pm:install yse_libraryitem_override
```

## Configuration

1. Go to *Structure > Paragraphs types* (`/admin/structure/paragraphs_type`) and
   edit *From library*.
2. Under *Behaviors*, enable *YSE LibraryItem Override* and the behaviors that
   editors can choose settings for.
3. Enable the same behaviors on the paragraph types stored in the library.

Editors then choose the settings on the *Behavior* tab of the *From library*
paragraph on a page.

Good to know:

- The override applies to every library item on every page as soon as the
  behavior is enabled. Versions 1.2 and 1.3 also had an *Override Stored
  Behaviors?* checkbox, but it had no effect and is gone.
- The settings on the page replace all stored behavior settings. They are not
  merged, so settings left empty on the page are empty.
- Paragraphs inside the stored paragraph keep their own settings.

Known limitations:

- If a page shows the same library item more than once, all copies get the
  settings of the last one.
- The library item keeps the settings of the page until the end of the request.
  Code that displays it again gets those settings, and code that saves its
  paragraph after displaying the page stores them.

With the core Help module installed, see also
`/admin/help/topic/yse_libraryitem_override.library_items`.

## Maintainers

- [slattery](https://github.com/slattery)
