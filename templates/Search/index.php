<?php
/**
 * @var \App\View\AppView $this
 * @var string $words
 * @var list<array<string, mixed>> $results
 * @var int|null $queryId
 * @var bool $failed
 */

$this->assign('title', 'Search');
$this->set('metaTitle', 'Search');
?>
<div class="post panel">
    <h1>Search</h1>
    <form class="search-form" role="search" method="get" action="<?= $this->Url->build(['_name' => 'search.index']) ?>">
        <label class="visually-hidden" for="q">Search the site</label>
        <input class="form-control" type="search" id="q" name="q" maxlength="100" value="<?= h($words) ?>" required>
        <button type="submit" class="btn-solid theme-primary">Search</button>
    </form>

    <?php if ($failed) : ?>
        <p class="notice">Search is not available right now. Try again later.</p>
    <?php elseif ($words !== '' && $results === []) : ?>
        <p>Nothing found for "<?= h($words) ?>". Try other words.</p>
    <?php elseif ($results !== []) : ?>
        <ul class="search-results">
            <?php foreach ($results as $result) : ?>
                <?php
                $go = ['_name' => 'search.go', 'id' => (string)$queryId, 'key' => (string)$result['key']];
                $url = $this->Url->build($go);
                ?>
                <li>
                    <a href="<?= $url ?>" rel="nofollow"><?= h($result['title']) ?></a>
                    <span class="meta"><?= h($result['type']) ?></span>
                    <p><?= h($result['summary']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
