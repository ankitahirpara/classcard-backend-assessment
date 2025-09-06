## Part 1: Query Optimization

### Problem

A common query joins `users`, `form_data`, and `form_options` to filter by tenant and search by option label. As data grows, performance slows due to `LIKE '%keyword%'`.

###  Option A: Eloquent + MySQL Indexes


For this i have make migration with index and eloquent query and relations in model.
##This:

->Filters at the relation level (whereHas) instead of joining everything.

->Eager-loads only matching form options (avoids N+1).

->Selects only needed fields (id, name, label).


###  Option B: 1.Laravel Scout + Meilisearch

## Installation

composer require laravel/scout
composer require meilisearch/meilisearch-php http-interop/http-factory-guzzle

Set up  `.env` file.
SCOUT_DRIVER=meilisearch
MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=masterKey

i have  made FormOption Searchable in // app/Models/FormOption.php
Run:
 php artisan scout:import "App\\Models\\FormOption"
 
##This:
-> Search speed: Meilisearch handles free-text search in label much faster than MySQL LIKE or even FULLTEXT.

->Reduced DB load: Only ids from Meilisearch are used in the SQL query.

->Scalability: Millions of form options → still fast lookup.

(great for large datasets and advanced search features).

###  Option B: 2. Denormalized Structures
##This:
Maintain a user_search_index table with user_id, tenant_id, user_name, option_labels.

Updated asynchronously when form options change.

Enables fast keyword searches without multiple joins.

###  Option c:Caching Strategies

##This:
Caching: Redis-based query caching, TTLs, and invalidation for paginated admin UIs.