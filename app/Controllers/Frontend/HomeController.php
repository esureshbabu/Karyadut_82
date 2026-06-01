<?php

namespace App\Controllers\Frontend;

use App\Modules\Cms\Models\CmsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseFrontendController
{
    public function index(): string
    {
        $data = [
            'title' => 'Welcome to Karyadut',
            'features' => ['Find Work', 'Provide Service', 'Take Service', 'Many More'],
            'year'     => date('Y'),
        ];
        return $this->render('Themes/frontend/pages/home', $data);
    }

    public function contentPage(string $page): string
    {
        $pageTitle = str_replace('-', '_', $page);
        $pageTitles = [
            'about_us' => ['about_us', 'About Us'],
            'terms_conditions' => ['terms_conditions', 'Terms & Conditions', 'Terms and Conditions'],
            'privacy_policy' => ['privacy_policy', 'Privacy Policy'],
        ];

        if (! isset($pageTitles[$pageTitle])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $cms = (new CmsModel())->getByTitles($pageTitles[$pageTitle]);

        if (! $cms) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('Themes/frontend/pages/cms_content', [
            'title'   => $this->formatPageTitle($pageTitle),
            'content' => $cms['description'],
        ]);
    }

    private function formatPageTitle(string $title): string
    {
        $titles = [
            'about_us'          => 'About Us',
            'terms_conditions'  => 'Terms and Conditions',
            'privacy_policy'    => 'Privacy Policy',
        ];

        return $titles[$title] ?? ucwords(str_replace('_', ' ', $title));
    }
}
