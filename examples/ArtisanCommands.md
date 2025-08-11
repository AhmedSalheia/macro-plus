## Artisan Commands:

### Macro Discovery:

to make sure the project discovers macros from all the packages with macros run this command:

```bash
php artisan macro:discover
```
---
### Macro Caching and Cache Clearing:

to create or clear cache files for the discovery to make performance faster, you could use these commands:

- **Caching**:
```bash
php artisan macro:cache
```

- **Clearing cache**:
```bash
php artisan macro:clear
```
---

### Macro Listing:
to list macros discovered by the package, you could specify it to only list cached macros using `--cached` option or only do fresh search using `--fresh`:

```bash
php artisan macro:list

php artisan macro:list --cached

php artisan macro:list --fresh
```

---

### IDE Helpers Generation:

```bash
php artisan macro:helpers_generate
```
---

### Creating a Macro:
to create a macro use this command:

```bash
php artisan make:macro <name> --macroable=<macroable>
```
just change <name> with your macro name and <macroable> with a supported macroable class in laravel.