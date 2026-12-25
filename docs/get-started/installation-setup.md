# Installation & Setup

You can install Footnotes via the plugin store, or through Composer.

## Craft Plugin Store

To install **Footnotes**, navigate to the _Plugin Store_ section of your Craft control panel, search for `Footnotes`, and click the _Install_ button.

## Composer

You can also add the package to your project using Composer and the command line.

1. Open your terminal and go to your Craft project:

```shell
cd /path/to/project
```

2. Then tell Composer to require the plugin, and Craft to install it:

```shell
composer require verbb/footnotes && php craft plugin/install footnotes
```

## First Steps

Add the **Footnote** button to the toolbar of each CKEditor field that needs it. [Footnotes in CKEditor](../feature-tour/footnotes-in-ckeditor.md) takes you through the editor workflow and the content it supports.
