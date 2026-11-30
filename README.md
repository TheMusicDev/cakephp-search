# TheMusicDev/Search

Site search on [SEAL](https://php-cmsig.github.io/search/) with Loupe: PHP and SQLite only (SQLite 3.35 or newer, in the web PHP and the command line). SEAL is below 1.0, so its version is pinned.

## Setup

1. Load the plugin and run `bin/cake migrations migrate -p TheMusicDev/Search`
2. Write sources implementing `TheMusicDev\Search\SourceInterface` and list them in `Search.sources`
3. Run `bin/cake search index` on every deploy and whenever the content changes

`/search?q=words` is the page. Settings and defaults: `config/app_default.php`.

## Search log

Table `search_queries`: the words, how many results, which result was opened, when. No IP address or user. Email addresses and anything that could be a serial number (eight or more characters with a digit, which includes many model numbers) are replaced before saving. Search pages are marked `noindex`, send only the origin as referrer and set `noAnalytics` for the layout. Nothing deletes old rows.

The controller extends the app's `App\Controller\AppController`.
