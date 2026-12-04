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
        $response->assertSee('https://www.linkedin.com/in/fernandicogeo', false);
        $response->assertSee('https://github.com/fernandicogeo', false);
        $response->assertSee('https://github.com/fernandicogeo/portfolio', false);
        $response->assertSee('https://www.instagram.com/fernandicogeo_', false);
        $response->assertSee('files/FOTO%20-%20FERNANDICO%20GEOVARDO.png', false);

        // About Me, Education, Work Experience, Career Interests
        $response->assertSee('Brief Profile');
        $response->assertSee('Education');
        $response->assertSee('Work Experience');
        $response->assertSee('Career Interests');
        $response->assertSee('System Analyst');
        $response->assertDontSee('Business Process Automation');

        // Technical Skills
        $response->assertSee('Technical Skills');
        $response->assertSee('C++');
        $response->assertSee('.NET');
        $response->assertSee('SQL Server');
        $response->assertSee('API Development');
        $response->assertDontSee('SAP Data Automation');

        // Featured Projects + slider modal hooks
        $response->assertSee('Featured Projects');
        $response->assertSee('Overall Equipment Effectiveness (OEE) Monitoring');
        $response->assertSee('Screenshot Coming Soon');
        $response->assertSee('projectModal');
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
}
