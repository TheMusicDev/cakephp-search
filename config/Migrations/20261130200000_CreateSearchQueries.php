<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateSearchQueries extends BaseMigration
{
    /**
     * @return void
     */
    public function change(): void
    {
        $this->table('search_queries')
            ->addColumn('words', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('results', 'integer', ['null' => false])
            ->addColumn('clicked', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addIndex(['words'])
            ->create();
    }
}
