<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_portfolio_home_renders_english_content_and_all_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Fernandico Geovardo');
        $response->assertSee('Digital Manufacturing Staff at PT Propan Raya ICC');
        $response->assertSee('S. Kom., Sriwijaya University');
        $response->assertSee('View Projects');
        $response->assertSee('Download CV');
        $response->assertSee('Download Portfolio PDF');
        $response->assertSee('/portfolio/download', false);
        $response->assertSee('https://www.linkedin.com/in/fernandicogeo', false);
        $response->assertSee('https://github.com/fernandicogeo', false);
        $response->assertSee('https://github.com/fernandicogeo/portfolio', false);
        $response->assertSee('https://www.instagram.com/fernandicogeo_', false);
        $response->assertSee('files/FOTO%20-%20FERNANDICO%20GEOVARDO.png', false);

        // Open Graph, Favicon, Theme Toggle & Mobile UX Controls
        $response->assertSee('favicon.svg', false);
        $response->assertSee('og:title', false);
        $response->assertSee('og:image', false);
        $response->assertSee('twitter:card', false);
        $response->assertSee('themeToggle', false);
        $response->assertSee('scrollProgress', false);
        $response->assertSee('backToTop', false);

        // About Me, Education, Work Experience (+ collapse toggle), Career Interests
        $response->assertSee('Brief Profile');
        $response->assertSee('Education');
        $response->assertSee('Work Experience');
        $response->assertSee('Show All Experience (7)');
        $response->assertSee('Career Interests');
        $response->assertSee('System Analyst');
        $response->assertDontSee('Business Process Automation');

        // Technical Skills
        $response->assertSee('Technical Skills');
        $response->assertSee('C++');
        $response->assertSee('.NET');
        $response->assertSee('SQL Server');
        $response->assertSee('API Development');
        $response->assertSee('President, BEM KM Faculty of Computer Science, Sriwijaya University');
        $response->assertSee('President, HMIF (Informatics Student Association), Sriwijaya University');
        $response->assertDontSee('SAP Data Automation');

        // Featured Projects + category filters + impact + live links + slider modal hooks
        $response->assertSee('Featured Projects');
        $response->assertSee('data-filter-category="manufacturing"', false);
        $response->assertSee('data-filter-category="web"', false);
        $response->assertSee('data-filter-category="mobile"', false);
        $response->assertSee('RMWH Labeling Schedule');
        $response->assertSee('RMWH Occupancy Area');
        $response->assertSee('KISS – Kopinfra Information Support System');
        $response->assertSee('Automatic Assign Workflow');
        $response->assertSee('Overall Equipment Effectiveness (OEE) Monitoring');
        $response->assertSee('Sep 2026 – Present');
        $response->assertSee('May 2026 – Aug 2026');
        $response->assertSee('Jan 2026 – Apr 2026');
        $response->assertSee('Apr 2025 – Dec 2025');
        $response->assertSee('Sep 2024 – Mar 2025');
        $response->assertSee('~19k–22k Sheets/Year Saved');
        $response->assertSee('Visit Live Site (easydata.my.id)');
        $response->assertSee('Visit Portal (kelas.pertaminagas.com)');
        $response->assertSee('KUD — Livestock & Financial Management System');
        $response->assertSee('TamanPempek — Culinary E-Commerce App');
        $response->assertSee('Nov 2024 – Mar 2025');
        $response->assertSee('Jun 2024 – Aug 2024');
        $response->assertSee('images/projects/rmwh-labeling-schedule-1.png', false);
        $response->assertSee('Screenshot Coming Soon');
        $response->assertSee('projectModal');
        $response->assertSee('imageFullscreen');
        $response->assertSee('fullscreenImg');
        $response->assertSee('carouselTrack');

        // Contact
        $response->assertSee('fernandico.geovardo01@gmail.com');
        $response->assertSee('089626033557');
    }

    public function test_cv_preview_page_embeds_ats_pdf(): void
    {
        $response = $this->get('/cv');

        $response->assertStatus(200);
        $response->assertSee('CV ATS - FERNANDICO GEOVARDO.pdf');
        $response->assertSee('/cv/file', false);
        $response->assertSee('/cv/download', false);
    }

    public function test_cv_file_and_download_serve_ats_pdf(): void
    {
        $inlineResponse = $this->get('/cv/file');
        $inlineResponse->assertStatus(200);
        $inlineResponse->assertHeader('content-type', 'application/pdf');

        $downloadResponse = $this->get('/cv/download');
        $downloadResponse->assertStatus(200);
        $downloadResponse->assertHeader('content-type', 'application/pdf');
        $downloadResponse->assertDownload('CV ATS - FERNANDICO GEOVARDO.pdf');
    }

    public function test_portfolio_pdf_view_and_download_work_correctly(): void
    {
        $viewResponse = $this->get('/portfolio/pdf-view');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('https://fernandicogeo.github.io/portfolio', false);
        $viewResponse->assertDontSee('Source Repo');
        $viewResponse->assertDontSee('https://github.com/fernandicogeo/portfolio', false);
        $viewResponse->assertSee('Featured Projects');
        $viewResponse->assertSee('RMWH Labeling Schedule');

        $downloadResponse = $this->get('/portfolio/download');
        $downloadResponse->assertStatus(200);
        $downloadResponse->assertHeader('content-type', 'application/pdf');
        $downloadResponse->assertDownload('Portfolio - Fernandico Geovardo.pdf');
    }
}
