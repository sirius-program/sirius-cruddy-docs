<?php

declare(strict_types=1);

namespace App\Support;

use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Extension\NormalizeHeadings\NormalizeHeadingsExtension;

final class Changelog
{
    private const string PACKAGE = 'sirius/laravel-builder';

    public function builder(): ?HtmlString
    {
        $directory = InstalledVersions::isInstalled(self::PACKAGE)
            ? InstalledVersions::getInstallPath(self::PACKAGE)
            : null;

        return $directory === null ? null : $this->read($directory . '/CHANGELOG.md');
    }

    public function documentation(): ?HtmlString
    {
        return $this->read(base_path('CHANGELOG.md'));
    }

    private function read(string $path): ?HtmlString
    {
        if (!File::isFile($path) || !File::isReadable($path)) {
            return null;
        }

        $body = trim(Str::replaceMatches('/\A# Changelog\h*\R/i', '', File::get($path)));
        if ($body === '') {
            return null;
        }

        return new HtmlString(Str::markdown($body, [
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
            'normalize_headings' => ['min_level' => 3, 'rebase_to_min_level' => true],
        ], [new NormalizeHeadingsExtension]));
    }
}
