## Prevent Lazy Loading

`Model::preventLazyLoading();` is used to prevent Laravel from automatically loading Eloquent relationships when they are accessed.

Lazy Loading happens when we access a relationship that was not loaded before. This can cause unnecessary database queries, especially when displaying multiple records.

To avoid this, we can use **Eager Loading** with `with()`.

For example:

```php
$books = books::with(['authors', 'genres'])->get();
```

This loads the books and their authors and genres in advance.

After enabling `preventLazyLoading()`, Laravel helps us detect accidental Lazy Loading instead of silently running extra queries.
