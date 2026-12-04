<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    /**
     * Render the main portfolio landing page.
     */
    public function index(): View
    {
        $data = config('portfolio');

        // Resolve multi-screenshot availability so uploaded images render automatically in cards and modals.
        $projects = array_map(function (array $project): array {
            $slides = array_map(function (array $shot): array {
                $relativePath = $shot['path'] ?? '';
                $fullPath = public_path($relativePath);
                $hasImage = $relativePath !== '' && is_file($fullPath);

                return [
                    'path' => $relativePath,
                    'caption' => $shot['caption'] ?? '',
                    'has_image' => $hasImage,
                    'url' => $hasImage ? asset($relativePath) . '?v=' . filemtime($fullPath) : null,
                ];
            }, $project['screenshots'] ?? []);

            $project['screenshots'] = $slides;
            $project['cover'] = $slides[0] ?? null;

            return $project;
        }, $data['projects']);

        $profile = $data['profile'];
        $photoRel = $profile['photo'] ?? '';
        $photoFullPath = $photoRel !== '' ? public_path($photoRel) : '';
        $hasPhoto = $photoRel !== '' && is_file($photoFullPath);
        $profile['has_photo'] = $hasPhoto;
        $profile['photo_url'] = $hasPhoto
            ? asset(implode('/', array_map('rawurlencode', explode('/', $photoRel)))) . '?v=' . filemtime($photoFullPath)
            : null;

        return view('portfolio.index', [
            'profile' => $profile,
            'highlights' => $data['highlights'],
            'education' => $data['education'],
            'experiences' => $data['experiences'],
            'careerInterests' => $data['career_interests'],
            'skills' => $data['skills'],
            'projectCategories' => $data['project_categories'] ?? [],
            'projects' => $projects,
        ]);
    }

    /**
     * Render the CV PDF preview page.
     */
    public function cv(): View
    {
        $profile = config('portfolio.profile');
        $filePath = $this->resolveCvPath();

        return view('portfolio.cv', [
            'profile' => $profile,
            'cvVersion' => filemtime($filePath),
        ]);
    }

    /**
     * Serve the CV PDF file inline for browser preview.
     */
    public function cvFile(): BinaryFileResponse
    {
        $filePath = $this->resolveCvPath();

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }

    /**
     * Download the CV PDF file.
     */
    public function downloadCv(): BinaryFileResponse
    {
        $filename = config('portfolio.profile.cv_filename', 'CV ATS - FERNANDICO GEOVARDO.pdf');
        $filePath = $this->resolveCvPath();

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }

    private function resolveCvPath(): string
    {
        $filename = config('portfolio.profile.cv_filename', 'CV ATS - FERNANDICO GEOVARDO.pdf');
        $filePath = public_path('files/' . $filename);

        abort_unless(is_file($filePath), 404, 'CV file not found.');

        return $filePath;
    }
}
