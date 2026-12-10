<?php

namespace App\Console\Commands;

use App\Http\Controllers\PortfolioController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class ExportPortfolioCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'portfolio:export
        {--output=docs : Output directory relative to project root}
        {--site-url=https://fernandicogeo.github.io/portfolio/ : Public GitHub Pages URL for social metadata}';

    /**
     * The console command description.
     */
    protected $description = 'Export the Laravel portfolio views and public assets into a static GitHub Pages bundle.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $outputOption = trim((string) $this->option('output'), "\\/ ");
        $outputOption = $outputOption !== '' ? $outputOption : 'docs';
        $outputDir = base_path($outputOption);

        $siteUrl = rtrim((string) $this->option('site-url'), '/') . '/';
        $config = config('portfolio', []);

        $this->info('Validating portfolio assets from config/portfolio.php...');
        $missingScreenshots = $this->validateAssets($config);

        $exportRoot = 'http://portfolio-export.local';
        $cvFilename = (string) ($config['profile']['cv_filename'] ?? 'CV ATS - FERNANDICO GEOVARDO.pdf');
        $portfolioPdfFilename = (string) ($config['profile']['portfolio_pdf_filename'] ?? 'Portfolio - Fernandico Geovardo.pdf');

        URL::forceRootUrl($exportRoot);

        try {
            /** @var PortfolioController $controller */
            $controller = app(PortfolioController::class);

            $rawHomeHtml = $controller->index()->render();
            $rawCvHtml = $controller->cv()->render();
        } finally {
            URL::forceRootUrl(null);
        }

        $staticHomeHtml = $this->rewriteHomeHtml($rawHomeHtml, $exportRoot, $siteUrl, $cvFilename, $portfolioPdfFilename);
        $staticCvHtml = $this->rewriteCvHtml($rawCvHtml, $exportRoot, $cvFilename);

        $this->prepareOutputDirectory($outputDir);
        $copiedAssets = $this->copyPublicAssets($outputDir);

        File::put($outputDir . DIRECTORY_SEPARATOR . 'index.html', $staticHomeHtml);
        File::put($outputDir . DIRECTORY_SEPARATOR . 'cv.html', $staticCvHtml);
        File::put($outputDir . DIRECTORY_SEPARATOR . '.nojekyll', '');

        $this->newLine();
        $this->info("Export complete -> {$outputDir}");
        $this->line(" - Generated index.html and cv.html");
        $this->line(" - Copied {$copiedAssets} public asset file(s) (css, js, images, files, favicon)");

        if ($missingScreenshots > 0) {
            $this->warn("Export finished with {$missingScreenshots} missing screenshot warning(s). Placeholder previews remain for missing files.");
        } else {
            $this->info('All configured screenshots are present and embedded.');
        }

        return self::SUCCESS;
    }

    /**
     * Validate configured CV, photo, and project screenshots against public/.
     */
    private function validateAssets(array $config): int
    {
        $profile = $config['profile'] ?? [];

        $photoPath = (string) ($profile['photo'] ?? '');
        if ($photoPath !== '' && !is_file(public_path($photoPath))) {
            $this->warn("Missing profile photo: public/{$photoPath}");
        }

        $cvFilename = (string) ($profile['cv_filename'] ?? '');
        if ($cvFilename !== '' && !is_file(public_path('files/' . $cvFilename))) {
            $this->warn("Missing CV PDF file: public/files/{$cvFilename}");
        }

        $portfolioPdfFilename = (string) ($profile['portfolio_pdf_filename'] ?? '');
        if ($portfolioPdfFilename !== '' && !is_file(public_path('files/' . $portfolioPdfFilename))) {
            $this->warn("Missing Portfolio PDF file: public/files/{$portfolioPdfFilename}");
        }

        $missingCount = 0;
        $totalCount = 0;

        foreach ($config['projects'] ?? [] as $project) {
            $projectName = $project['name'] ?? ($project['slug'] ?? 'Unknown Project');
            foreach ($project['screenshots'] ?? [] as $index => $shot) {
                $totalCount++;
                $relPath = (string) ($shot['path'] ?? '');
                if ($relPath === '' || !is_file(public_path($relPath))) {
                    $missingCount++;
                    $slideNum = $index + 1;
                    $caption = $shot['caption'] ?? "Slide {$slideNum}";
                    $this->warn("Missing screenshot [{$projectName} - {$caption}]:");
                    $this->line("  public/{$relPath}");
                }
            }
        }

        $foundCount = $totalCount - $missingCount;
        $this->line("Checked {$totalCount} configured project screenshot(s): {$foundCount} found, {$missingCount} missing.");

        return $missingCount;
    }

    /**
     * Rewrite rendered index HTML URLs for relative GitHub Pages hosting.
     */
    private function rewriteHomeHtml(string $html, string $exportRoot, string $siteUrl, string $cvFilename, string $portfolioPdfFilename): string
    {
        $encodedCvPath = './files/' . rawurlencode($cvFilename);
        $escapedCvName = e($cvFilename);
        $encodedPortfolioPdfPath = './files/' . rawurlencode($portfolioPdfFilename);
        $escapedPortfolioPdfName = e($portfolioPdfFilename);
        $escapedRoot = str_replace('/', '\/', $exportRoot);

        // Preserve absolute URLs for Open Graph / Twitter metadata
        $html = str_replace([
            'content="' . $exportRoot . '"',
            'content="' . $exportRoot . '/files/',
            'content="' . $exportRoot . '/images/',
        ], [
            'content="' . $siteUrl . '"',
            'content="' . $siteUrl . 'files/',
            'content="' . $siteUrl . 'images/',
        ], $html);

        // Rewrite HTML links and asset paths to relative ./ paths
        $html = str_replace([
            'href="' . $exportRoot . '/portfolio/download"',
            'href="' . $exportRoot . '/cv/download"',
            'href="' . $exportRoot . '/cv"',
            'href="' . $exportRoot . '"',
            $exportRoot . '/favicon.svg',
            $exportRoot . '/css/',
            $exportRoot . '/js/',
            $exportRoot . '/files/',
            $exportRoot . '/images/',
        ], [
            'href="' . $encodedPortfolioPdfPath . '" download="' . $escapedPortfolioPdfName . '"',
            'href="' . $encodedCvPath . '" download="' . $escapedCvName . '"',
            'href="./cv.html"',
            'href="./index.html"',
            './favicon.svg',
            './css/',
            './js/',
            './files/',
            './images/',
        ], $html);

        // Rewrite JSON-escaped URLs inside data-project-json
        $html = str_replace([
            $escapedRoot . '\/images\/',
            $escapedRoot . '\/files\/',
            $escapedRoot . '\/',
            $escapedRoot,
        ], [
            '.\/images\/',
            '.\/files\/',
            '.\/',
            '.',
        ], $html);

        return str_replace($exportRoot . '/', './', $html);
    }

    /**
     * Rewrite rendered CV preview HTML URLs for relative GitHub Pages hosting.
     */
    private function rewriteCvHtml(string $html, string $exportRoot, string $cvFilename): string
    {
        $encodedCvPath = './files/' . rawurlencode($cvFilename);
        $escapedCvName = e($cvFilename);
        $quotedRoot = preg_quote($exportRoot, '#');

        $html = (string) preg_replace(
            [
                '#href="' . $quotedRoot . '/cv/download(\?v=\d+)?"#',
                '#href="' . $quotedRoot . '/cv/file(\?v=\d+)?"#',
                '#src="' . $quotedRoot . '/cv/file(\?v=\d+)?"#',
            ],
            [
                'href="' . $encodedCvPath . '$1" download="' . $escapedCvName . '"',
                'href="' . $encodedCvPath . '$1"',
                'src="' . $encodedCvPath . '$1"',
            ],
            $html
        );

        $html = str_replace('href="' . $exportRoot . '"', 'href="./index.html"', $html);

        return str_replace($exportRoot . '/', './', $html);
    }

    /**
     * Ensure output directory exists and reset managed asset subdirectories.
     */
    private function prepareOutputDirectory(string $outputDir): void
    {
        if (!is_dir($outputDir)) {
            File::makeDirectory($outputDir, 0755, true);
        }

        foreach (['css', 'js', 'images', 'files'] as $subDir) {
            $target = $outputDir . DIRECTORY_SEPARATOR . $subDir;
            if (is_dir($target)) {
                File::deleteDirectory($target);
            }
        }
    }

    /**
     * Copy required frontend assets from public/ to the export directory.
     */
    private function copyPublicAssets(string $outputDir): int
    {
        $copied = 0;

        foreach (['css', 'js', 'images', 'files'] as $subDir) {
            $sourceDir = public_path($subDir);
            $destDir = $outputDir . DIRECTORY_SEPARATOR . $subDir;
            $copied += $this->copyDirectorySafely($sourceDir, $destDir);
        }

        $faviconSrc = public_path('favicon.svg');
        if (is_file($faviconSrc)) {
            File::copy($faviconSrc, $outputDir . DIRECTORY_SEPARATOR . 'favicon.svg');
            $copied++;
        }

        return $copied;
    }

    /**
     * Recursively copy static asset files while skipping .gitkeep, .env, and .php files.
     */
    private function copyDirectorySafely(string $sourceDir, string $destDir): int
    {
        if (!is_dir($sourceDir)) {
            return 0;
        }

        if (!is_dir($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $count = 0;
        foreach (scandir($sourceDir) ?: [] as $item) {
            if ($item === '.' || $item === '..' || $item === '.gitkeep') {
                continue;
            }

            $srcPath = $sourceDir . DIRECTORY_SEPARATOR . $item;
            $dstPath = $destDir . DIRECTORY_SEPARATOR . $item;

            if (is_dir($srcPath)) {
                $count += $this->copyDirectorySafely($srcPath, $dstPath);
                continue;
            }

            if (str_starts_with($item, '.env') || str_ends_with(strtolower($item), '.php')) {
                continue;
            }

            File::copy($srcPath, $dstPath);
            $count++;
        }

        return $count;
    }
}
