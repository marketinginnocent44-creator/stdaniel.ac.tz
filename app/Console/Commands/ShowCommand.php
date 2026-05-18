<?php

namespace App\Console\Commands;

use Illuminate\Database\Console\ShowCommand as BaseShowCommand;
use Illuminate\Database\ConnectionResolverInterface;

class ShowCommand extends BaseShowCommand
{
    /**
     * Wrap the parent handle with a catch so that
     * php artisan db:show doesn't crash when the server
     * lacks performance_schema.session_status (XAMPP/WAMP).
     */
    public function handle(ConnectionResolverInterface $connections)
    {
        try {
            return parent::handle($connections);
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), 'performance_schema.session_status')) {
                return $this->runWithFallback($connections);
            }
            throw $e;
        }
    }

    protected function runWithFallback(ConnectionResolverInterface $connections): int
    {
        $con = $connections->connection();
        $grammar = $con->getQueryGrammar();

        $platform = [
            'platform' => [
                'name'              => $con->getDriverTitle(),
                'connection'        => $con->getName(),
                'version'           => $con->getServerVersion(),
                'open_connections'  => $this->getThreadCount($con),
            ],
            'tables' => $this->getTables($con),
        ];

        if ($this->option('views')) {
            $platform['views'] = $this->getViews($con);
        }

        if ($this->option('types')) {
            $platform['types'] = $this->getTypes($con);
        }

        $this->display($platform);

        return static::SUCCESS;
    }

    protected function getThreadCount($connection): int|string
    {
        try {
            return (int) $connection->selectOne(
                $connection->getQueryGrammar()->compileThreadCount()
            )->Value;
        } catch (\Throwable) {
            return 'N/A';
        }
    }

    protected function getTables($connection)
    {
        $schema = $connection->getSchemaBuilder();
        $tables = $schema->getTables();

        return collect($tables)->map(fn ($table) => [
            'name' => $table['name'],
            'rows' => $this->option('counts')
                ? (int) $connection->withoutTablePrefix(
                    fn ($c) => $c->table($table['schema_qualified_name'])->count()
                  )
                : null,
            'size' => $table['size'] ?? null,
            'engine' => $table['engine'] ?? null,
            'collation' => $table['collation'] ?? null,
            'comment' => $table['comment'] ?? null,
        ]);
    }

    protected function getViews($connection)
    {
        $schema = $connection->getSchemaBuilder();
        $views = $schema->getViews();

        return collect($views)->map(fn ($view) => [
            'name' => $view['name'],
            'rows' => $this->option('counts')
                ? (int) $connection->withoutTablePrefix(
                    fn ($c) => $c->table($view['schema_qualified_name'])->count()
                  )
                : null,
        ]);
    }

    protected function getTypes($connection)
    {
        $schema = $connection->getSchemaBuilder();

        return $schema->getTypes()->map(fn ($type) => [
            'name' => $type['name'],
        ]);
    }
}
