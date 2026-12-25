<?php

namespace App\Console\Commands;

use App\Services\Sitemap\SitemapGenerator;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate {--force : Regenerate even if the current sitemap is younger than the configured interval}';

    protected $description = 'Generate the public XML sitemap';

    public function handle(SitemapGenerator $generator)
    {
        $interval = (int) config('sitemap.interval_days', 14);

        if (!$this->option('force') && $generator->isFresh($interval)) {
            $this->info('Sitemap is still fresh; generation skipped.');

            return 0;
        }

        $count = $generator->generate();

        $this->info(sprintf('Sitemap generated: %d URLs written to %s.', $count, $generator->path()));

        return 0;
    }
}
