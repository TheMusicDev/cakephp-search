<?php
declare(strict_types=1);

namespace TheMusicDev\Search\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\Log\Log;
use RuntimeException;
use TheMusicDev\Search\Index;
use TheMusicDev\Search\Model\Table\QueriesTable;
use Throwable;

/**
 * The search page and the step through which a result is opened.
 */
class SearchController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $words = $this->request->getQuery('q');
        $words = is_string($words) ? mb_substr(trim($words), 0, 100) : '';
        $results = [];
        $queryId = null;
        $failed = false;

        if ($words !== '') {
            try {
                $results = (new Index())->search($words, (int)Configure::read('Search.limit'));
            } catch (Throwable $e) {
                Log::error('Search failed: ' . $e->getMessage());
                $failed = true;
            }
            if (!$failed) {
                $queries = $this->queries();
                $queryId = $queries->saveOrFail($queries->newEntity([
                    'words' => QueriesTable::scrub($words),
                    'results' => count($results),
                ]))->get('id');
            }
        }

        // The words are in the address: keep it out of search engines, analytics and,
        // through the referrer, the pages opened from here.
        $this->response = $this->response
            ->withHeader('X-Robots-Tag', 'noindex')
            ->withHeader('Referrer-Policy', 'origin');
        $this->set(compact('words', 'results', 'queryId', 'failed') + ['noAnalytics' => true]);
    }

    /**
     * Note which result was opened and go there. The address comes from the index,
     * never from the visitor.
     *
     * @param string $id Logged search.
     * @param string $key Document opened.
     * @return \Cake\Http\Response|null
     */
    public function go(string $id, string $key): ?Response
    {
        try {
            $document = (new Index())->get($key);
        } catch (RuntimeException $e) {
            Log::error('Search failed: ' . $e->getMessage());
            $document = null;
        }
        if ($document === null) {
            throw new NotFoundException();
        }
        $this->queries()->updateAll(['clicked' => $document['url']], ['id' => (int)$id, 'clicked IS' => null]);

        return $this->redirect((string)$document['url']);
    }

    /**
     * @return \TheMusicDev\Search\Model\Table\QueriesTable
     */
    private function queries(): QueriesTable
    {
        /** @var \TheMusicDev\Search\Model\Table\QueriesTable $table */
        $table = $this->fetchTable('TheMusicDev/Search.Queries');

        return $table;
    }
}
