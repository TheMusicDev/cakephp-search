<?php
declare(strict_types=1);

namespace TheMusicDev\Search\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;

/**
 * What was searched for. Nothing here says who searched.
 */
class QueriesTable extends Table
{
    /**
     * @param array<string, mixed> $config Table config.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('search_queries');
        $this->addBehavior('Timestamp', ['events' => ['Model.beforeSave' => ['created' => 'new']]]);
    }

    /**
     * The words as they may be stored: no email addresses, and nothing that could be
     * a serial number (eight or more characters with a digit). Drive model numbers
     * look the same, so they go too.
     *
     * @param string $words What was typed.
     * @return string
     */
    public static function scrub(string $words): string
    {
        $words = (string)preg_replace('/\S*@\S*/u', '[email]', mb_strtolower($words));
        $kept = array_map(
            function (string $word): string {
                $plain = (string)preg_replace('/[^\p{L}\p{N}]/u', '', $word);

                return mb_strlen($plain) >= 8 && preg_match('/\p{N}/u', $plain) ? '[number]' : $word;
            },
            preg_split('/\s+/u', $words, -1, PREG_SPLIT_NO_EMPTY) ?: [],
        );

        return mb_substr(implode(' ', $kept), 0, 100);
    }

    /**
     * One row per distinct search: how often, how often a result was opened, when
     * last, and the most results it ever had.
     *
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query.
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findSummary(SelectQuery $query): SelectQuery
    {
        return $query
            ->select([
                'words' => $this->aliasField('words'),
                'times' => $query->func()->count('*'),
                'opened' => $query->func()->count($this->aliasField('clicked')),
                'results' => $query->func()->max($this->aliasField('results')),
                // Without the type, max() reads the date as a number: only the year is left.
                'last' => $query->func()->max($this->aliasField('created'), ['datetime']),
            ])
            ->groupBy($this->aliasField('words'))
            ->orderByDesc('times')
            ->orderByDesc('last');
    }
}
