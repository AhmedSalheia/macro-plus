## Change Main Project (App) Macros Path or Namespace:

to change the main project macros path you should change `app.path` in `config/macroplus.php`:

```php
return [
    ...
    "app" => [
        "path" => "",//Your New Path Here,
        "namespace" => "" //PSR-4 Namespace Respecting the path change
    ],
    ...
];
```

### Notes:
- you should change the namespace when changing the path to respect PSR-4 autoload rules.
- Namespace and Path should point to the same place, Path hold the directory data while Namespace holds the classes namespaces.