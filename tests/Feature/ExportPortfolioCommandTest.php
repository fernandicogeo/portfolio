<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExportPortfolioCommandTest extends TestCase
{
    private string $tempExportDir = 'storage/framework/testing-docs-export';

    protected function tearDown(): void
    {
        $fullPath = base_path($this->tempExportDir);
        if (is_dir($fullPath)) {
            File::deleteDirectory($fullPath);
        }

        parent::tearDown();
    }

    public function test_portfolio_export_generates_static_site_with_relative_paths_and_assets(): void
    {
        $this->artisan('portfolio:export', [
            '--output' => $this->tempExportDir,
            '--site-url' => 'https://fernandicogeo.github.io/portfolio/',
        ])->assertExitCode(0);

        $exportRoot = base_path($this->tempExportDir);
        $indexPath = $exportRoot . DIRECTORY_SEPARATOR . 'index.html';
        $cvPath = $exportRoot . DIRECTORY_SEPARATOR . 'cv.html';

        $this->assertFileExists($indexPath);
        $this->assertFileExists($cvPath);
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . '.nojekyll');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'favicon.svg');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'portfolio.css');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'portfolio.js');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . 'CV ATS - FERNANDICO GEOVARDO.pdf');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . 'Portfolio - Fernandico Geovardo.pdf');
        $this->assertFileExists($exportRoot . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'projects' . DIRECTORY_SEPARATOR . 'rmwh-labeling-schedule-1.png');

        $indexHtml = File::get($indexPath);
        $cvHtml = File::get($cvPath);

        // Uses GitHub Pages subpath-safe relative URLs and embeds real screenshots
        $this->assertStringContainsString('./css/portfolio.css', $indexHtml);
        $this->assertStringContainsString('./js/portfolio.js', $indexHtml);
        $this->assertStringContainsString('./favicon.svg', $indexHtml);
        $this->assertStringContainsString('./cv.html', $indexHtml);
        $this->assertStringContainsString('./files/Portfolio%20-%20Fernandico%20Geovardo.pdf', $indexHtml);
        $this->assertStringContainsString('./images/projects/rmwh-labeling-schedule-1.png', $indexHtml);
        $this->assertStringContainsString('.\/images\/projects\/rmwh-labeling-schedule-1.png', $indexHtml);
        $this->assertStringContainsString('"has_image":true', html_entity_decode($indexHtml, ENT_QUOTES));
        $this->assertStringContainsString('https://fernandicogeo.github.io/portfolio/', $indexHtml);
        $this->assertStringContainsString('imageFullscreen', $indexHtml);
        $this->assertStringContainsString('KUD — Livestock &amp; Financial Management System', $indexHtml);
        $this->assertStringContainsString('TamanPempek — Culinary E-Commerce App', $indexHtml);

        $this->assertStringNotContainsString('portfolio-export.local', $indexHtml);

        // CV preview page works offline/statically
        $this->assertStringContainsString('./index.html', $cvHtml);
        $this->assertStringContainsString('./files/CV%20ATS%20-%20FERNANDICO%20GEOVARDO.pdf', $cvHtml);
        $this->assertStringNotContainsString('portfolio-export.local', $cvHtml);

        // Never leaks .env or .php files into export directory
        $leakedFiles = collect(File::allFiles($exportRoot))->filter(function ($file) {
            $name = $file->getFilename();
            return str_starts_with($name, '.env') || str_ends_with(strtolower($name), '.php');
        });
        $this->assertCount(0, $leakedFiles);
    }

    public function test_portfolio_export_warns_when_configured_screenshot_is_missing(): void
    {
        $projects = Config::get('portfolio.projects', []);
        $projects[0]['screenshots'][] = [
            'path' => 'images/projects/non-existent-shot.png',
            'caption' => 'Missing Preview',
        ];
        Config::set('portfolio.projects', $projects);

        $this->artisan('portfolio:export', [
            '--output' => $this->tempExportDir,
        ])
            ->expectsOutputToContain('Missing screenshot')
            ->expectsOutputToContain('non-existent-shot.png')
            ->assertExitCode(0);
    }
}
